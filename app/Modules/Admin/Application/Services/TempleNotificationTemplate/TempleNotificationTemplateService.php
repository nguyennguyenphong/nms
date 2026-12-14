<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNotificationTemplate;

use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationTemplateRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleNotificationTemplate as TempleNotificationTemplateEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleNotificationTemplateService extends BaseService
{
    public function __construct(
        protected TempleNotificationTemplateRepositoryInterface $repository
    ) {}

    /**
     * @return array<int, TempleNotificationTemplateEntity>
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function getTotalTemplates(): int
    {
        return $this->repository->getTotalTemplates();
    }

    public function getTotalInactiveTemplates(): int
    {
        return $this->repository->getTotalInactiveTemplates();
    }

    public function getTotalDeletedTemplates(): int
    {
        return $this->repository->getTotalDeletedTemplates();
    }

    public function create(TempleNotificationTemplateEntity $entity): TempleNotificationTemplateEntity
    {
        return $this->transaction(fn (): TempleNotificationTemplateEntity => $this->repository->create($entity));
    }

    public function findById(int $id): TempleNotificationTemplateEntity
    {
        return $this->repository->findById($id);
    }

    public function update(int $id, TempleNotificationTemplateEntity $entity): UpdateResult
    {
        return $this->transaction(function () use ($id, $entity): UpdateResult {
            $existing = $this->repository->findById($id);

            if (! $this->hasChanges($existing, $entity)) {
                return new UpdateResult($existing, false);
            }

            return new UpdateResult($this->repository->update($entity), true);
        });
    }

    public function delete(int $id): bool
    {
        return $this->transaction(fn (): bool => $this->repository->delete($id));
    }

    /**
     * @return array{total: int, active: int, inactive: int, deleted: int}
     */
    public function getStats(): array
    {
        return $this->repository->getStats();
    }

    private function hasChanges(
        TempleNotificationTemplateEntity $existing,
        TempleNotificationTemplateEntity $updated
    ): bool {
        return trim((string) $existing->getName()) !== trim((string) $updated->getName())
            || $existing->getSlug() !== $updated->getSlug()
            || $existing->getDescription() !== $updated->getDescription()
            || $existing->getChannel() !== $updated->getChannel()
            || $existing->getSubject() !== $updated->getSubject()
            || $existing->getEmailContent() !== $updated->getEmailContent()
            || $existing->getSmsContent() !== $updated->getSmsContent()
            || $existing->getPushContent() !== $updated->getPushContent()
            || $existing->getInAppContent() !== $updated->getInAppContent()
            || ($existing->getVariables() ?? []) !== ($updated->getVariables() ?? [])
            || $existing->getIsActive() !== $updated->getIsActive();
    }
}
