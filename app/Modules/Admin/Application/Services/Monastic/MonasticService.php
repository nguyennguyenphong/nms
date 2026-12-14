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
                userId: $dto->userId,
                dharmaName: $dto->dharmaName,
                fullName: $dto->fullName,
                hanNomName: $dto->hanNomName,
                lineageSect: $dto->lineageSect,
                teacherName: $dto->teacherName,
                gender: $dto->gender,
                roleAtTemple: $dto->roleAtTemple,
                rankTitle: $dto->rankTitle,
                avatar: $dto->avatar,
                displayOrder: $dto->displayOrder,
                isCurrent: $dto->isCurrent,
                isPublished: $dto->isPublished,
                isDeceased: $dto->isDeceased,
                dateOfDeath: $dto->dateOfDeath,
                ordinationDate: $dto->ordinationDate,
                preceptDate: $dto->preceptDate,
                educationLevel: $dto->educationLevel,
                biography: $dto->biography,
                createdBy: $dto->createdBy,
                updatedBy: $dto->updatedBy,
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
            $avatarPath = $dto->avatar ?? ($dto->removeAvatar ? null : $oldAvatarPath);

            $entity = MonasticEntity::update(
                id: $existing->getId(),
                userId: $dto->userId,
                dharmaName: $dto->dharmaName,
                fullName: $dto->fullName,
                hanNomName: $dto->hanNomName,
                lineageSect: $dto->lineageSect,
                teacherName: $dto->teacherName,
                gender: $dto->gender,
                roleAtTemple: $dto->roleAtTemple,
                rankTitle: $dto->rankTitle,
                avatar: $avatarPath,
                displayOrder: $dto->displayOrder,
                isCurrent: $dto->isCurrent,
                isPublished: $dto->isPublished,
                isDeceased: $dto->isDeceased,
                dateOfDeath: $dto->dateOfDeath,
                ordinationDate: $dto->ordinationDate,
                preceptDate: $dto->preceptDate,
                educationLevel: $dto->educationLevel,
                biography: $dto->biography,
                updatedBy: $dto->updatedBy,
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
        return $entity->getUserId() !== $dto->userId
            || trim($entity->getDharmaName()) !== trim($dto->dharmaName)
            || trim((string) $entity->getFullName()) !== trim((string) $dto->fullName)
            || trim((string) $entity->getHanNomName()) !== trim((string) $dto->hanNomName)
            || trim((string) $entity->getLineageSect()) !== trim((string) $dto->lineageSect)
            || trim((string) $entity->getTeacherName()) !== trim((string) $dto->teacherName)
            || $entity->getGender() !== $dto->gender
            || trim((string) $entity->getRoleAtTemple()) !== trim((string) $dto->roleAtTemple)
            || trim((string) $entity->getRankTitle()) !== trim((string) $dto->rankTitle)
            || ($dto->avatar !== null && $entity->getAvatar() !== $dto->avatar)
            || ($dto->removeAvatar && $dto->avatar === null && ! empty($entity->getAvatar()))
            || $entity->getDisplayOrder() !== $dto->displayOrder
            || $entity->getIsCurrent() !== $dto->isCurrent
            || $entity->getIsPublished() !== $dto->isPublished
            || ($entity->getIsDeceased() ?? false) !== $dto->isDeceased
            || $entity->getDateOfDeath() !== $dto->dateOfDeath
            || ($entity->getOrdinationDate()?->toDateString() !== $dto->ordinationDate?->toDateString())
            || ($entity->getPreceptDate()?->toDateString() !== $dto->preceptDate?->toDateString())
            || trim((string) $entity->getEducationLevel()) !== trim((string) $dto->educationLevel)
            || trim((string) $entity->getBiography()) !== trim((string) $dto->biography);
    }
}
