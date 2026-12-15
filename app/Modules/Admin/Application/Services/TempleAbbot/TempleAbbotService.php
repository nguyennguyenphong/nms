<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleAbbot;

use App\Modules\Admin\Application\Contracts\Repositories\TempleAbbotRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleAbbot\TempleAbbotDTO;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\TempleAbbot as TempleAbbotEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleAbbotService extends BaseService
{
    public function __construct(
        protected TempleAbbotRepositoryInterface $repository,
        private readonly TempleAbbotMediaHelper $mediaHelper,
    ) {}

    /** @return array<int, TempleAbbotEntity> */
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

    public function create(TempleAbbotDTO $dto): TempleAbbotEntity
    {
        return $this->transaction(function () use ($dto): TempleAbbotEntity {
            $displayOrder = $dto->displayOrder;
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $this->repository->getMaxDisplayOrder() + 1;
            }

            $entity = TempleAbbotEntity::create(
                dharmaName: $dto->dharmaName,
                hanNomName: $dto->hanNomName,
                fullName: $dto->fullName,
                dateOfBirth: $dto->dateOfBirth,
                dateOfDeath: $dto->dateOfDeath,
                ordinationYear: $dto->ordinationYear,
                tenure: $dto->tenure,
                tenureStartYear: $dto->tenureStartYear,
                tenureEndYear: $dto->tenureEndYear,
                isCurrent: $dto->isCurrent,
                achievements: $dto->achievements,
                note: $dto->note,
                education: $dto->education,
                lineageSect: $dto->lineageSect,
                teacherName: $dto->teacherName,
                monasticId: $dto->monasticId,
                homeTown: $dto->homeTown,
                isPublished: $dto->isPublished,
                status: $dto->status,
                avatar: $dto->avatar,
                displayOrder: $displayOrder,
                createdBy: $dto->createdBy,
                updatedBy: $dto->updatedBy
            );

            $created = $this->repository->create($entity);

            $this->mediaHelper->dispatchAvatarSync(
                modelId: $created->getId(),
                avatar: $created->getAvatar(),
                achievements: $created->getAchievements(),
                note: $created->getNote(),
                actorId: $dto->createdBy,
                dharmaName: $created->getDharmaName(),
            );

            return $created;
        });
    }

    public function findById(int $id): TempleAbbotEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleAbbotDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existingModel = $this->repository->findById($dto->id);

            if (! $existingModel) {
                throw new NotFoundException('Not found temple abbot by '.$dto->id);
            }

            $displayOrder = $dto->displayOrder;
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $existingModel->getDisplayOrder();
            }

            if (! $this->hasChanges($existingModel, $dto, $displayOrder)) {
                return new UpdateResult($existingModel, false);
            }

            $avatarPath = $this->mediaHelper->resolveMediaField(
                $existingModel->getAvatarAbbot(),
                $dto->avatar,
                $dto->removeAvatar,
            );

            $entity = TempleAbbotEntity::update(
                id: $existingModel->getId(),
                dharmaName: $dto->dharmaName,
                hanNomName: $dto->hanNomName,
                fullName: $dto->fullName,
                dateOfBirth: $dto->dateOfBirth,
                dateOfDeath: $dto->dateOfDeath,
                ordinationYear: $dto->ordinationYear,
                tenure: $dto->tenure,
                tenureStartYear: $dto->tenureStartYear,
                tenureEndYear: $dto->tenureEndYear,
                isCurrent: $dto->isCurrent,
                achievements: $dto->achievements,
                note: $dto->note,
                education: $dto->education,
                lineageSect: $dto->lineageSect,
                teacherName: $dto->teacherName,
                monasticId: $dto->monasticId,
                homeTown: $dto->homeTown,
                isPublished: $dto->isPublished,
                status: $dto->status,
                avatar: $avatarPath,
                displayOrder: $displayOrder,
                version: $dto->version,
                updatedBy: $dto->updatedBy
            );

            $updated = $this->repository->update($entity);

            $this->mediaHelper->dispatchAvatarSync(
                modelId: $updated->getId(),
                avatar: $avatarPath,
                achievements: $dto->achievements,
                note: $dto->note,
                actorId: $dto->updatedBy,
                dharmaName: $dto->dharmaName,
            );

            return new UpdateResult($updated, true);
        });
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getTotalBiographies(): int
    {
        return $this->repository->getTotalBiographies();
    }

    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    /**
     * @return array{total: int, current: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        return $this->repository->getStats();
    }

    public function getTotalHiddenData(): int
    {
        return $this->repository->getTotalHiddenData();
    }

    private function hasChanges(TempleAbbotEntity $entity, TempleAbbotDTO $dto, int $displayOrder): bool
    {
        return trim($entity->getDharmaName()) !== trim($dto->dharmaName)
            || trim((string) $entity->getHanNomName()) !== trim((string) $dto->hanNomName)
            || trim($entity->getFullName()) !== trim($dto->fullName)
            || (int) $entity->getDateOfBirth() !== (int) $dto->dateOfBirth
            || $entity->getDateOfDeath() !== $dto->dateOfDeath
            || $entity->getOrdinationYear() !== $dto->ordinationYear
            || trim((string) $entity->getTenure()) !== trim((string) $dto->tenure)
            || $entity->getTenureStartYear() !== $dto->tenureStartYear
            || $entity->getTenureEndYear() !== $dto->tenureEndYear
            || $entity->getIsCurrent() !== $dto->isCurrent
            || trim((string) $entity->getAchievements()) !== trim((string) $dto->achievements)
            || trim((string) $entity->getNote()) !== trim((string) $dto->note)
            || trim((string) $entity->getEducation()) !== trim((string) $dto->education)
            || trim((string) $entity->getLineageSect()) !== trim((string) $dto->lineageSect)
            || trim((string) $entity->getTeacherName()) !== trim((string) $dto->teacherName)
            || $entity->getMonasticId() !== $dto->monasticId
            || trim((string) $entity->getHomeTown()) !== trim((string) $dto->homeTown)
            || $entity->getStatus() !== $dto->status
            || $entity->getIsPublished() !== $dto->isPublished
            || $dto->removeAvatar
            || ($dto->avatar !== null && trim((string) $entity->getAvatarAbbot()) !== trim((string) $dto->avatar))
            || (int) $entity->getDisplayOrder() !== (int) $displayOrder;
    }
}
