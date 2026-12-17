<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNotificationCampaign;

use App\Models\TempleNotificationCampaign as TempleNotificationCampaignModel;
use App\Models\TempleNotificationLog;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationCampaignRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleNotificationCampaign\TempleNotificationCampaignDTO;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleNotificationCampaign as TempleNotificationCampaignEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Class TempleNotificationCampaignService
 *
 * Handles core domain business logic and transactions for Temple Notification Campaigns.
 */
class TempleNotificationCampaignService extends BaseService
{
    public function __construct(
        protected TempleNotificationCampaignRepositoryInterface $repository,
        protected ?TempleNotificationCampaignDispatchService $dispatchService = null,
    ) {
        $this->dispatchService ??= new TempleNotificationCampaignDispatchService;
    }

    /**
     * Get all campaigns as domain entities.
     *
     * @return array<int, TempleNotificationCampaignEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    /**
     * Get paginated campaign records based on filter parameters.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    /**
     * Create a new campaign record.
     */
    public function create(TempleNotificationCampaignDTO $dto): TempleNotificationCampaignEntity
    {
        return $this->transaction(function () use ($dto) {
            $slug = ! empty($dto->slug) ? Str::slug($dto->slug) : null;

            $entity = TempleNotificationCampaignEntity::create(
                notificationCategoryId: $dto->notificationCategoryId,
                templateId: $dto->templateId,
                title: $dto->title,
                slug: $slug,
                description: $dto->description,
                channel: $dto->channel,
                targetType: $dto->targetType,
                segmentFilter: $dto->segmentFilter,
                scheduleType: $dto->scheduleType,
                scheduledAt: $dto->scheduledAt,
                recurrencePattern: $dto->recurrencePattern,
                status: $dto->status,
                createdBy: $dto->createdBy ? (int) $dto->createdBy : null,
                updatedBy: $dto->updatedBy ? (int) $dto->updatedBy : null
            );

            return $this->repository->create($entity);
        });
    }

    /**
     * Find a campaign domain entity by ID.
     */
    public function findById(int $id): TempleNotificationCampaignEntity
    {
        return $this->repository->findById($id);
    }

    /**
     * Update an existing campaign.
     *
     * @throws NotFoundException
     */
    public function update(TempleNotificationCampaignDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existingModel = $this->repository->findById($dto->id);

            if (! $existingModel) {
                throw new NotFoundException('Not found temple notification campaign by '.$dto->id);
            }

            $slug = $this->resolveSlugForUpdate($existingModel, $dto);

            if (! $this->hasChanges($existingModel, $dto, $slug)) {
                return new UpdateResult($existingModel, false);
            }

            $entity = TempleNotificationCampaignEntity::update(
                id: $existingModel->getId(),
                notificationCategoryId: $dto->notificationCategoryId,
                templateId: $dto->templateId,
                title: $dto->title,
                slug: $slug,
                description: $dto->description,
                channel: $dto->channel,
                targetType: $dto->targetType,
                segmentFilter: $dto->segmentFilter,
                scheduleType: $dto->scheduleType,
                scheduledAt: $dto->scheduledAt,
                recurrencePattern: $dto->recurrencePattern,
                status: $dto->status,
                version: $dto->version,
                updatedBy: $dto->updatedBy ? (int) $dto->updatedBy : null
            );

            $updated = $this->repository->update($entity);

            return new UpdateResult($updated, true);
        });
    }

    /**
     * Delete a campaign by code inside a database transaction.
     */
    public function delete(int $id): bool
    {
        return $this->transaction(function () use ($id) {
            $campaign = $this->repository->findById($id);

            TempleNotificationLog::query()
                ->where('campaign_id', $campaign->getId())
                ->delete();

            return $this->repository->delete($id);
        });
    }

    /**
     * Get the total count of active campaigns.
     */
    public function getTotalCampaigns(): int
    {
        return $this->repository->getTotalCampaigns();
    }

    /**
     * Get the total count of soft-deleted campaigns.
     */
    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    /**
     * Get the total count of draft campaigns.
     */
    public function getTotalDraftData(): int
    {
        return $this->repository->getTotalDraftData();
    }

    /**
     * @return array{total: int, draft: int, scheduled: int, completed: int, deleted: int}
     */
    public function getStats(): array
    {
        return $this->repository->getStats();
    }

    /**
     * Scan and dispatch all due scheduled and recurring campaigns.
     *
     * @return array{processed: int, logs_created: int}
     */
    public function dispatchDueCampaigns(?Carbon $now = null): array
    {
        return $this->dispatchService->dispatchDueCampaigns($now);
    }

    /**
     * Dispatch a single campaign by code manually or from worker trigger.
     *
     * @return int Number of notification logs generated
     *
     * @throws NotFoundException
     */
    public function dispatchCampaignByCode(int $id): int
    {
        return $this->dispatchService->dispatchCampaignByCode($id);
    }

    private function resolveSlugForUpdate(
        TempleNotificationCampaignEntity $existingModel,
        TempleNotificationCampaignDTO $dto,
    ): string {
        $nameChanged = trim($existingModel->getTitle()) !== trim($dto->title);
        $slugManuallyChanged = ! empty($dto->slug) && Str::slug($dto->slug) !== $existingModel->getSlug();

        if ($slugManuallyChanged) {
            return Str::slug($dto->slug);
        }

        if ($nameChanged || empty($dto->slug)) {
            $modelInstance = TempleNotificationCampaignModel::where('id', $dto->id)->first();

            return $modelInstance
                ? generateSlug($modelInstance, $dto->title)
                : Str::slug($dto->title);
        }

        return (string) $existingModel->getSlug();
    }

    /**
     * Determine if any campaign attributes have changed compared to DTO inputs.
     */
    private function hasChanges(TempleNotificationCampaignEntity $entity, TempleNotificationCampaignDTO $dto, ?string $slug): bool
    {
        return trim($entity->getTitle()) !== trim($dto->title)
            || trim((string) $entity->getSlug()) !== trim((string) $slug)
            || $entity->getNotificationCategoryId() !== $dto->notificationCategoryId
            || $entity->getTemplateId() !== $dto->templateId
            || trim((string) $entity->getDescription()) !== trim((string) $dto->description)
            || $entity->getChannel() !== $dto->channel
            || $entity->getTargetType() !== $dto->targetType
            || $entity->getSegmentFilter() !== $dto->segmentFilter
            || $entity->getScheduleType() !== $dto->scheduleType
            || ! $this->datesEqual($entity->getScheduledAtCarbon(), $dto->scheduledAt)
            || $entity->getRecurrencePattern() !== $dto->recurrencePattern
            || $entity->getStatus() !== $dto->status;
    }

    private function datesEqual(?Carbon $left, ?Carbon $right): bool
    {
        if ($left === null || $right === null) {
            return $left === null && $right === null;
        }

        return $left->equalTo($right);
    }
}
