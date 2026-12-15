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
            $entity = BuddhistEntity::create(
                userId: $dto->userId,
                dharmaName: $dto->dharmaName,
                fullName: $dto->fullName,
                dateOfBirth: $dto->dateOfBirth,
                gender: $dto->gender,
                address: $dto->address,
                city: $dto->city,
                ward: $dto->ward,
                hasTakenRefuge: $dto->hasTakenRefuge,
                refugeDate: $dto->refugeDate,
                refugeMaster: $dto->refugeMaster,
                refugeCertificateNumber: $dto->refugeCertificateNumber,
                occupation: $dto->occupation,
                educationLevel: $dto->educationLevel,
                volunteerSkills: $dto->volunteerSkills,
                urlQualification: $dto->urlQualification,
                memberStatus: $dto->memberStatus,
                createdBy: $dto->createdBy,
                updatedBy: $dto->updatedBy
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
                userId: $dto->userId,
                dharmaName: $dto->dharmaName,
                fullName: $dto->fullName,
                dateOfBirth: $dto->dateOfBirth,
                gender: $dto->gender,
                address: $dto->address,
                city: $dto->city,
                ward: $dto->ward,
                hasTakenRefuge: $dto->hasTakenRefuge,
                refugeDate: $dto->refugeDate,
                refugeMaster: $dto->refugeMaster,
                refugeCertificateNumber: $dto->refugeCertificateNumber,
                occupation: $dto->occupation,
                educationLevel: $dto->educationLevel,
                volunteerSkills: $dto->volunteerSkills,
                urlQualification: $dto->urlQualification,
                memberStatus: $dto->memberStatus,
                updatedBy: $dto->updatedBy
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

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        $total = $this->repository->getTotalBuddhists();
        $hidden = $this->repository->getTotalHiddenData();
        $deleted = $this->repository->getTotalDeletedData();

        return [
            'total' => $total,
            'active' => max(0, $total - $hidden),
            'hidden' => $hidden,
            'deleted' => $deleted,
        ];
    }

    private function hasChanges(BuddhistEntity $entity, BuddhistDTO $dto): bool
    {
        return $entity->getUserId() !== $dto->userId
            || trim((string) $entity->getDharmaName()) !== trim((string) $dto->dharmaName)
            || trim($entity->getFullName()) !== trim($dto->fullName)
            || ($entity->getDateOfBirth()?->toDateString() !== $dto->dateOfBirth?->toDateString())
            || $entity->getGender() !== $dto->gender
            || trim((string) $entity->getAddress()) !== trim((string) $dto->address)
            || trim((string) $entity->getCity()) !== trim((string) $dto->city)
            || trim((string) $entity->getWard()) !== trim((string) $dto->ward)
            || $entity->getHasTakenRefuge() !== $dto->hasTakenRefuge
            || ($entity->getRefugeDate()?->toDateString() !== $dto->refugeDate?->toDateString())
            || trim((string) $entity->getRefugeMaster()) !== trim((string) $dto->refugeMaster)
            || trim((string) $entity->getRefugeCertificateNumber()) !== trim((string) $dto->refugeCertificateNumber)
            || trim((string) $entity->getOccupation()) !== trim((string) $dto->occupation)
            || trim((string) $entity->getEducationLevel()) !== trim((string) $dto->educationLevel)
            || $entity->getVolunteerSkills() !== $dto->volunteerSkills
            || $entity->getUrlQualification() !== $dto->urlQualification
            || $entity->getMemberStatus() !== $dto->memberStatus;
    }
}
