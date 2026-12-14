<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Monastic;

use App\Modules\Admin\Application\Contracts\Repositories\MonasticRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Monastic\MonasticDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\Monastic as MonasticEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MonasticService extends BaseService
{
    public function __construct(
        protected MonasticRepositoryInterface $repository,
    ) {}

    /** @return array<int, MonasticEntity> */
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

    public function create(MonasticDTO $dto): MonasticEntity
    {
        return $this->transaction(function () use ($dto): MonasticEntity {

            $entity = MonasticEntity::create(
                user_id: $dto->user_id,
                dharma_name: $dto->dharma_name,
                full_name: $dto->full_name,
                han_nom_name: $dto->han_nom_name,
                lineage_sect: $dto->lineage_sect,
                teacher_name: $dto->teacher_name,
                gender: $dto->gender,
                role_at_temple: $dto->role_at_temple,
                rank_title: $dto->rank_title,
                avatar: $dto->avatar,
                display_order: $dto->display_order,
                is_current: $dto->is_current,
                is_published: $dto->is_published,
                is_deceased: $dto->is_deceased,
                date_of_death: $dto->date_of_death,
                ordination_date: $dto->ordination_date,
                precept_date: $dto->precept_date,
                education_level: $dto->education_level,
                biography: $dto->biography,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by,
                version: 1
            );

            return $this->repository->create($entity);
        });
    }

    public function findById(int $id): MonasticEntity
    {
        return $this->repository->findById($id);
    }

    public function update(MonasticDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existing = $this->repository->findById($dto->id);

            if (! $existing) {
                throw new NotFoundException('Not found Monastic member by code: '.$dto->id);
            }

            if (! $this->hasChanges($existing, $dto)) {
                return new UpdateResult($existing, false);
            }

            $oldAvatarPath = $existing->getAvatar();
            $avatarPath = $dto->avatar ?? ($dto->remove_avatar ? null : $oldAvatarPath);

            $entity = MonasticEntity::update(
                id: $existing->getId(),
                user_id: $dto->user_id,
                dharma_name: $dto->dharma_name,
                full_name: $dto->full_name,
                han_nom_name: $dto->han_nom_name,
                lineage_sect: $dto->lineage_sect,
                teacher_name: $dto->teacher_name,
                gender: $dto->gender,
                role_at_temple: $dto->role_at_temple,
                rank_title: $dto->rank_title,
                avatar: $avatarPath,
                display_order: $dto->display_order,
                is_current: $dto->is_current,
                is_published: $dto->is_published,
                is_deceased: $dto->is_deceased,
                date_of_death: $dto->date_of_death,
                ordination_date: $dto->ordination_date,
                precept_date: $dto->precept_date,
                education_level: $dto->education_level,
                biography: $dto->biography,
                updated_by: $dto->updated_by,
                version: $dto->version ?? $existing->getVersion()
            );

            $updated = $this->repository->update($entity);

            if ($oldAvatarPath && $oldAvatarPath !== $avatarPath) {
                $cleanPath = ltrim(str_replace('storage/', '', $oldAvatarPath), '/');

                DB::afterCommit(static function () use ($cleanPath): void {
                    $disk = Storage::disk('public');
                    if ($disk->exists($cleanPath)) {
                        $disk->delete($cleanPath);
                    }
                });
            }

            return new UpdateResult($updated, true);
        });
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getTotalMonastics(): int
    {
        return $this->repository->getTotalMonastics();
    }

    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    public function getTotalHiddenData(): int
    {
        return $this->repository->getTotalHiddenData();
    }

    private function hasChanges(MonasticEntity $entity, MonasticDTO $dto): bool
    {
        return $entity->getUserId() !== $dto->user_id
            || trim($entity->getDharmaName()) !== trim($dto->dharma_name)
            || trim((string) $entity->getFullName()) !== trim((string) $dto->full_name)
            || trim((string) $entity->getHanNomName()) !== trim((string) $dto->han_nom_name)
            || trim((string) $entity->getLineageSect()) !== trim((string) $dto->lineage_sect)
            || trim((string) $entity->getTeacherName()) !== trim((string) $dto->teacher_name)
            || $entity->getGender() !== $dto->gender
            || trim((string) $entity->getRoleAtTemple()) !== trim((string) $dto->role_at_temple)
            || trim((string) $entity->getRankTitle()) !== trim((string) $dto->rank_title)
            || ($dto->avatar !== null && $entity->getAvatar() !== $dto->avatar)
            || ($dto->remove_avatar && $dto->avatar === null && ! empty($entity->getAvatar()))
            || $entity->getDisplayOrder() !== $dto->display_order
            || $entity->getIsCurrent() !== $dto->is_current
            || $entity->getIsPublished() !== $dto->is_published
            || ($entity->getIsDeceased() ?? false) !== $dto->is_deceased
            || $entity->getDateOfDeath() !== $dto->date_of_death
            || ($entity->getOrdinationDate()?->toDateString() !== $dto->ordination_date?->toDateString())
            || ($entity->getPreceptDate()?->toDateString() !== $dto->precept_date?->toDateString())
            || trim((string) $entity->getEducationLevel()) !== trim((string) $dto->education_level)
            || trim((string) $entity->getBiography()) !== trim((string) $dto->biography);
    }
}
