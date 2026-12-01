<?php

namespace App\Modules\Admin\Application\Services\TempleAbbot;

use App\Modules\Admin\Application\Contracts\Repositories\TempleAbbotRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleAbbot\TempleAbbotDTO;
use App\Modules\Admin\Domain\Entities\TempleAbbot as TempleAbbotEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Infrastructure\Jobs\ProcessTempleAbbotImage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TempleAbbotService
{
    public function __construct(
        protected TempleAbbotRepositoryInterface $repository
    ) {}

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function create(TempleAbbotDTO $dto): TempleAbbotEntity
    {
        return DB::transaction(function () use ($dto) {
            $code = (string) Str::uuid7();

            $displayOrder = $dto->display_order;
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $this->repository->getMaxDisplayOrder() + 1;
            }

            $entity = TempleAbbotEntity::create(
                code: $code,
                dharma_name: $dto->dharma_name,
                han_nom_name: $dto->han_nom_name,
                full_name: $dto->full_name,
                date_of_birth: $dto->date_of_birth,
                date_of_death: $dto->date_of_death,
                ordination_year: $dto->ordination_year,
                tenure: $dto->tenure,
                tenure_start_year: $dto->tenure_start_year,
                tenure_end_year: $dto->tenure_end_year,
                is_current: $dto->is_current,
                achievements: $dto->achievements,
                note: $dto->note,
                education: $dto->education,
                lineage_sect: $dto->lineage_sect,
                teacher_name: $dto->teacher_name,
                monastic_id: $dto->monastic_id,
                home_town: $dto->home_town,
                is_published: $dto->is_published,
                status: $dto->status,
                avatar: $dto->avatar,
                display_order: $displayOrder,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by
            );

            $created = $this->repository->create($entity);

            if ($dto->avatar && str_contains($dto->avatar, 'temp/')) {
                ProcessTempleAbbotImage::dispatch(
                    tempPath: $dto->avatar,
                    templeAbbotId: $created->getId()
                )->afterCommit();
            }

            return $created;
        });
    }

    public function findByCode(string $code): TempleAbbotEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(TempleAbbotDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto) {
            $existingModel = $this->repository->findByCode($dto->code);

            if (! $existingModel) {
                throw new NotFoundException('Not found temple abbot by '.$dto->code);
            }

            $displayOrder = $dto->display_order;
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $existingModel->getDisplayOrder();
            }

            if (! $this->hasChanges($existingModel, $dto, $displayOrder)) {
                return new UpdateResult($existingModel, false);
            }

            $oldAvatarPath = $existingModel->getAvatarAbbot();

            $entity = TempleAbbotEntity::update(
                id: $existingModel->getId(),
                code: $dto->code,
                dharma_name: $dto->dharma_name,
                han_nom_name: $dto->han_nom_name,
                full_name: $dto->full_name,
                date_of_birth: $dto->date_of_birth,
                date_of_death: $dto->date_of_death,
                ordination_year: $dto->ordination_year,
                tenure: $dto->tenure,
                tenure_start_year: $dto->tenure_start_year,
                tenure_end_year: $dto->tenure_end_year,
                is_current: $dto->is_current,
                achievements: $dto->achievements,
                note: $dto->note,
                education: $dto->education,
                lineage_sect: $dto->lineage_sect,
                teacher_name: $dto->teacher_name,
                monastic_id: $dto->monastic_id,
                home_town: $dto->home_town,
                is_published: $dto->is_published,
                status: $dto->status,
                avatar: $oldAvatarPath,
                display_order: $displayOrder,
                version: $dto->version,
                updated_by: $dto->updated_by
            );

            $updated = $this->repository->update($entity);

            if ($dto->avatar && str_contains($dto->avatar, 'temp/')) {
                ProcessTempleAbbotImage::dispatch(
                    tempPath: $dto->avatar,
                    templeAbbotId: $updated->getId(),
                    oldPath: $oldAvatarPath
                )->afterCommit();
            }

            return new UpdateResult($updated, true);
        });
    }

    public function delete(string $code): bool
    {
        return $this->repository->delete($code);
    }

    public function getTotalBiographies(): int
    {
        return $this->repository->getTotalBiographies();
    }

    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    public function getTotalHiddenData(): int
    {
        return $this->repository->getTotalHiddenData();
    }

    private function hasChanges(TempleAbbotEntity $entity, TempleAbbotDTO $dto, int $displayOrder): bool
    {
        return trim($entity->getDharmaName()) !== trim($dto->dharma_name)
            || trim((string) $entity->getHanNomName()) !== trim((string) $dto->han_nom_name)
            || trim($entity->getFullName()) !== trim($dto->full_name)
            || (int) $entity->getDateOfBirth() !== (int) $dto->date_of_birth
            || $entity->getDateOfDeath() !== $dto->date_of_death
            || $entity->getOrdinationYear() !== $dto->ordination_year
            || trim((string) $entity->getTenure()) !== trim((string) $dto->tenure)
            || $entity->getTenureStartYear() !== $dto->tenure_start_year
            || $entity->getTenureEndYear() !== $dto->tenure_end_year
            || (int) $entity->getIsCurrent() !== (int) $dto->is_current
            || trim((string) $entity->getAchievements()) !== trim((string) $dto->achievements)
            || trim((string) $entity->getNote()) !== trim((string) $dto->note)
            || trim((string) $entity->getEducation()) !== trim((string) $dto->education)
            || trim((string) $entity->getLineageSect()) !== trim((string) $dto->lineage_sect)
            || trim((string) $entity->getTeacherName()) !== trim((string) $dto->teacher_name)
            || $entity->getMonasticId() !== $dto->monastic_id
            || trim((string) $entity->getHomeTown()) !== trim((string) $dto->home_town)
            || (int) $entity->getStatus() !== (int) $dto->status
            || (int) $entity->getIsPublished() !== (int) $dto->is_published
            || ($dto->avatar !== null && trim((string) $entity->getAvatarAbbot()) !== trim((string) $dto->avatar))
            || (int) $entity->getDisplayOrder() !== (int) $displayOrder;
    }
}
