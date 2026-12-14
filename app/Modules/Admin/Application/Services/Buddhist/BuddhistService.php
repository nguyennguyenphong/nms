<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\Buddhist;

use App\Modules\Admin\Application\Contracts\Repositories\BuddhistRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Buddhist\BuddhistDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\BaseService;
use App\Modules\Admin\Domain\Entities\Buddhist as BuddhistEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class BuddhistService extends BaseService
{
    public function __construct(
        protected BuddhistRepositoryInterface $repository
    ) {}

    /**
     * @return array<int, BuddhistEntity>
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

    public function create(BuddhistDTO $dto): BuddhistEntity
    {
        return $this->transaction(function () use ($dto): BuddhistEntity {
            $id = (string) Str::uuid7();

            $entity = BuddhistEntity::create(
                user_id: $dto->user_id,
                dharma_name: $dto->dharma_name,
                full_name: $dto->full_name,
                date_of_birth: $dto->date_of_birth,
                gender: $dto->gender,
                address: $dto->address,
                city: $dto->city,
                ward: $dto->ward,
                refuge_date: $dto->refuge_date,
                refuge_master: $dto->refuge_master,
                refuge_certificate_number: $dto->refuge_certificate_number,
                occupation: $dto->occupation,
                education_level: $dto->education_level,
                volunteer_skills: $dto->volunteer_skills,
                url_qualification: $dto->url_qualification,
                member_status: $dto->member_status,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by
            );

            return $this->repository->create($entity);
        });
    }

    public function findById(int $id): BuddhistEntity
    {
        return $this->repository->findById($id);
    }

    public function update(BuddhistDTO $dto): UpdateResult
    {
        return $this->transaction(function () use ($dto): UpdateResult {
            $existing = $this->repository->findById($dto->id);

            if (! $existing) {
                throw new NotFoundException('Not found Buddhist profile by code: '.$dto->id);
            }

            if (! $this->hasChanges($existing, $dto)) {
                return new UpdateResult($existing, false);
            }

            $entity = BuddhistEntity::update(
                id: $existing->getId(),
                user_id: $dto->user_id,
                dharma_name: $dto->dharma_name,
                full_name: $dto->full_name,
                date_of_birth: $dto->date_of_birth,
                gender: $dto->gender,
                address: $dto->address,
                city: $dto->city,
                ward: $dto->ward,
                refuge_date: $dto->refuge_date,
                refuge_master: $dto->refuge_master,
                refuge_certificate_number: $dto->refuge_certificate_number,
                occupation: $dto->occupation,
                education_level: $dto->education_level,
                volunteer_skills: $dto->volunteer_skills,
                url_qualification: $dto->url_qualification,
                member_status: $dto->member_status,
                updated_by: $dto->updated_by
            );

            $updated = $this->repository->update($entity);

            return new UpdateResult($updated, true);
        });
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getTotalBuddhists(): int
    {
        return $this->repository->getTotalBuddhists();
    }

    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    public function getTotalHiddenData(): int
    {
        return $this->repository->getTotalHiddenData();
    }

    private function hasChanges(BuddhistEntity $entity, BuddhistDTO $dto): bool
    {
        return $entity->getUserId() !== $dto->user_id
            || trim((string) $entity->getDharmaName()) !== trim((string) $dto->dharma_name)
            || trim($entity->getFullName()) !== trim($dto->full_name)
            || ($entity->getDateOfBirth()?->toDateString() !== $dto->date_of_birth?->toDateString())
            || $entity->getGender() !== $dto->gender
            || trim((string) $entity->getAddress()) !== trim((string) $dto->address)
            || trim((string) $entity->getCity()) !== trim((string) $dto->city)
            || trim((string) $entity->getWard()) !== trim((string) $dto->ward)
            || ($entity->getRefugeDate()?->toDateString() !== $dto->refuge_date?->toDateString())
            || trim((string) $entity->getRefugeMaster()) !== trim((string) $dto->refuge_master)
            || trim((string) $entity->getRefugeCertificateNumber()) !== trim((string) $dto->refuge_certificate_number)
            || trim((string) $entity->getOccupation()) !== trim((string) $dto->occupation)
            || trim((string) $entity->getEducationLevel()) !== trim((string) $dto->education_level)
            || $entity->getVolunteerSkills() !== $dto->volunteer_skills
            || $entity->getUrlQualification() !== $dto->url_qualification
            || $entity->getMemberStatus() !== $dto->member_status;
    }
}
