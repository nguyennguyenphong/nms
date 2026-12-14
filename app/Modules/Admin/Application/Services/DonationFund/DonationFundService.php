<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\DonationFund;

use App\Models\DonationFund as DonationFundModel;
use App\Modules\Admin\Application\Contracts\Repositories\DonationFundRepositoryInterface;
use App\Modules\Admin\Application\DTOs\DonationFund\DonationFundDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Service class handling core business logic for Donation Funds.
 */
class DonationFundService extends BaseService
{
    public const STATS_CACHE_KEY = 'donation_fund_stats';

    public function __construct(
        protected DonationFundRepositoryInterface $repository,
    ) {}

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        /** @var array{total: int, active: int, hidden: int, deleted: int} */
        return $this->rememberStats(
            self::STATS_CACHE_KEY,
            fn (): array => $this->repository->getStats()
        );
    }

    /**
     * @return array<int, DonationFundEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(DonationFundDTO $dto): DonationFundEntity
    {
        return $this->transaction(function () use ($dto): DonationFundEntity {
            $slug = ! empty($dto->slug) ? Str::slug($dto->slug) : null;

            $displayOrder = $this->resolveDisplayOrderForCreate($dto->display_order);
            $startDate = ! empty($dto->start_date) ? Carbon::parse($dto->start_date) : null;
            $endDate = ! empty($dto->end_date) ? Carbon::parse($dto->end_date) : null;

            $entity = DonationFundEntity::create(
                slug: $slug,
                fund_name: $dto->fund_name,
                description: $dto->description,
                goal_amount: $dto->goal_amount,
                raised_amount: $dto->raised_amount,
                start_date: $startDate,
                end_date: $endDate,
                is_active: $dto->is_active,
                display_order: $displayOrder,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by
            );

            $created = $this->repository->create($entity);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return $created;
        });
    }

    public function findById(int $id): DonationFundEntity
    {
        return $this->repository->findById($id);
    }

    public function update(DonationFundDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existingModel = $this->repository->findById((int) $dto->id);

            if (! $existingModel) {
                throw new NotFoundException('Not found donation fund by '.$dto->id);
            }

            $displayOrder = $this->resolveDisplayOrderForUpdate($existingModel, $dto->display_order);
            $slug = $this->resolveSlugForUpdate($existingModel, $dto);

            $startDate = ! empty($dto->start_date) ? Carbon::parse($dto->start_date) : null;
            $endDate = ! empty($dto->end_date) ? Carbon::parse($dto->end_date) : null;

            if (! $this->hasChanges($existingModel, $dto, $displayOrder, $slug, $startDate, $endDate)) {
                return new UpdateResult($existingModel, false);
            }

            $entity = DonationFundEntity::update(
                id: $existingModel->getId(),
                slug: $slug,
                fund_name: $dto->fund_name,
                description: $dto->description,
                goal_amount: $dto->goal_amount,
                raised_amount: $dto->raised_amount,
                start_date: $startDate,
                end_date: $endDate,
                is_active: $dto->is_active,
                display_order: $displayOrder,
                updated_by: $dto->updated_by
            );

            $updated = $this->repository->update($entity);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return new UpdateResult($updated, true);
        });
    }

    /**
     * Delete a donation fund and cascade soft delete to associated donations.
     */
    public function delete(int $id): bool
    {
        return $this->transaction(function () use ($id): bool {
            $entity = $this->repository->findById($id);
            $this->repository->cascadeDeleteDonations($entity->getId());

            $deleted = $this->repository->delete($id);
            $this->forgetCacheKeys(self::STATS_CACHE_KEY);

            return $deleted;
        });
    }

    /**
     * @return array<int, array{id: int, title: string}>
     */
    public function getDeleteDependencies(int $id): array
    {
        return $this->repository->getDeleteDependencies($id);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function getTotalFunds(): int
    {
        return $this->repository->getTotalFunds();
    }

    public function getActiveFunds(): int
    {
        return $this->repository->getTotalActiveFunds();
    }

    public function getTotalDeletedFunds(): int
    {
        return $this->repository->getTotalDeletedFunds();
    }

    public function getTotalHiddenFunds(): int
    {
        return $this->repository->getTotalHiddenFunds();
    }

    public function getHiddenFunds(): int
    {
        return $this->repository->getTotalHiddenFunds();
    }

    private function resolveDisplayOrderForCreate(?int $displayOrder): int
    {
        if (empty($displayOrder) || $displayOrder <= 0) {
            return $this->repository->getMaxDisplayOrder() + 1;
        }

        $conflicting = $this->repository->findByDisplayOrder($displayOrder);
        if ($conflicting !== null) {
            throw new BusinessException("Thứ tự hiển thị {$displayOrder} đã trùng với quỹ '{$conflicting->getFundName()}'. Vui lòng chọn số khác.");
        }

        return $displayOrder;
    }

    private function resolveDisplayOrderForUpdate(DonationFundEntity $existing, ?int $displayOrder): int
    {
        if (empty($displayOrder) || $displayOrder <= 0) {
            return $existing->getDisplayOrder();
        }

        $conflicting = $this->repository->findByDisplayOrder($displayOrder);
        if ($conflicting !== null && $conflicting->getId() !== $existing->getId()) {
            throw new BusinessException("Thứ tự hiển thị {$displayOrder} đã trùng với quỹ '{$conflicting->getFundName()}'. Vui lòng chọn số khác.");
        }

        return $displayOrder;
    }

    private function resolveSlugForUpdate(DonationFundEntity $existing, DonationFundDTO $dto): string
    {
        $nameChanged = trim((string) $existing->getFundName()) !== trim((string) $dto->fund_name);
        $slugManuallyChanged = ! empty($dto->slug) && Str::slug($dto->slug) !== $existing->getSlug();

        if ($slugManuallyChanged) {
            return Str::slug((string) $dto->slug);
        }

        if ($nameChanged || empty($existing->getSlug()) || empty($dto->slug)) {
            $model = new DonationFundModel;
            $model->id = $existing->getId();

            return generateSlug($model, $dto->fund_name);
        }

        return (string) $existing->getSlug();
    }

    private function hasChanges(
        DonationFundEntity $entity,
        DonationFundDTO $dto,
        int $displayOrder,
        ?string $slug,
        ?Carbon $startDate,
        ?Carbon $endDate
    ): bool {
        $entityStartDate = $entity->getStartDate() ? Carbon::parse($entity->getStartDate())->format('d-m-Y') : null;
        $dtoStartDate = $startDate ? $startDate->format('d-m-Y') : null;

        $entityEndDate = $entity->getEndDate() ? Carbon::parse($entity->getEndDate())->format('d-m-Y') : null;
        $dtoEndDate = $endDate ? $endDate->format('d-m-Y') : null;

        $entityGoal = $entity->getGoalAmount();
        $dtoGoal = $dto->goal_amount;

        $entityRaised = $entity->getRaisedAmount();
        $dtoRaised = $dto->raised_amount ?? 0.0;

        return trim((string) $entity->getFundName()) !== trim((string) $dto->fund_name)
            || ($entity->getSlug() !== $slug)
            || str_replace(["\r\n", "\r"], "\n", trim((string) $entity->getDescription())) !== str_replace(["\r\n", "\r"], "\n", trim((string) $dto->description))
            || $entityGoal !== $dtoGoal
            || $entityRaised !== $dtoRaised
            || $entityStartDate !== $dtoStartDate
            || $entityEndDate !== $dtoEndDate
            || $entity->getIsActive() !== $dto->is_active
            || (int) $entity->getDisplayOrder() !== (int) $displayOrder;
    }
}
