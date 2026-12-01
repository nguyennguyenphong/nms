<?php

namespace App\Modules\Admin\Application\Services\TempleNotificationTemplate;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Domain\Entities\TempleNotificationTemplate as TempleNotificationTemplateEntity;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNotificationTemplateRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TempleNotificationTemplateService
{
    protected TempleNotificationTemplateRepositoryInterface $repository;

    public function __construct(TempleNotificationTemplateRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return TempleNotificationTemplateEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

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
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): TempleNotificationTemplateEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(string $code, TempleNotificationTemplateEntity $entity): UpdateResult
    {
        return DB::transaction(function () use ($code, $entity) {
            $existing = $this->repository->findByCode($code);

            if (! $this->hasChanges($existing, $entity)) {
                return new UpdateResult($existing, false);
            }

            return new UpdateResult($this->repository->update($entity), true);
        });
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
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
            || (int) $existing->getIsActive() !== (int) $updated->getIsActive();
    }
}
