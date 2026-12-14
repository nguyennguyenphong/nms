<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Buddhist as BuddhistModel;
use App\Modules\Admin\Application\Contracts\Repositories\BuddhistRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Buddhist as BuddhistEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class BuddhistRepositoryImpl extends BaseRepository implements BuddhistRepositoryInterface
{
    protected BuddhistModel $model;

    public function __construct(BuddhistModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, BuddhistEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, BuddhistModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (BuddhistModel $model): BuddhistEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(BuddhistEntity $entity): BuddhistEntity
    {
        $model = $this->model->create([
            'user_id' => $entity->getUserId(),
            'dharma_name' => $entity->getDharmaName(),
            'full_name' => $entity->getFullName(),
            'date_of_birth' => $entity->getDateOfBirth()?->toDateString(),
            'gender' => $entity->getGender(),
            'address' => $entity->getAddress(),
            'city' => $entity->getCity(),
            'ward' => $entity->getWard(),
            'refuge_date' => $entity->getRefugeDate()?->toDateString(),
            'refuge_master' => $entity->getRefugeMaster(),
            'refuge_certificate_number' => $entity->getRefugeCertificateNumber(),
            'occupation' => $entity->getOccupation(),
            'education_level' => $entity->getEducationLevel(),
            'volunteer_skills' => $entity->getVolunteerSkills(),
            'url_qualification' => $entity->getUrlQualification(),
            'member_status' => $entity->getMemberStatus(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): BuddhistEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('Buddhist not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(BuddhistEntity $entity): BuddhistEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'user_id' => $entity->getUserId(),
            'dharma_name' => $entity->getDharmaName(),
            'full_name' => $entity->getFullName(),
            'date_of_birth' => $entity->getDateOfBirth()?->toDateString(),
            'gender' => $entity->getGender(),
            'address' => $entity->getAddress(),
            'city' => $entity->getCity(),
            'ward' => $entity->getWard(),
            'refuge_date' => $entity->getRefugeDate()?->toDateString(),
            'refuge_master' => $entity->getRefugeMaster(),
            'refuge_certificate_number' => $entity->getRefugeCertificateNumber(),
            'occupation' => $entity->getOccupation(),
            'education_level' => $entity->getEducationLevel(),
            'volunteer_skills' => $entity->getVolunteerSkills(),
            'url_qualification' => $entity->getUrlQualification(),
            'member_status' => $entity->getMemberStatus(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('Buddhist with identifier not found');
        }

        return true;
    }

    private function mapToEntity(BuddhistModel $model): BuddhistEntity
    {
        return new BuddhistEntity(
            id: $model->id,
            user_id: $model->user_id,
            dharma_name: $model->dharma_name,
            full_name: $model->full_name,
            date_of_birth: $this->parseCarbon($model->date_of_birth),
            gender: $model->gender,
            address: $model->address,
            city: $model->city,
            ward: $model->ward,
            refuge_date: $this->parseCarbon($model->refuge_date),
            refuge_master: $model->refuge_master,
            refuge_certificate_number: $model->refuge_certificate_number,
            occupation: $model->occupation,
            education_level: $model->education_level,
            volunteer_skills: $model->volunteer_skills,
            url_qualification: $model->url_qualification,
            member_status: $model->member_status,
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by,
            created_name: $model->creator?->name ?? null,
            updated_name: $model->updater?->name ?? null
        );
    }

    public function getTotalBuddhists(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalDeletedData(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getTotalHiddenData(): int
    {
        return $this->model->query()->where('member_status', false)->count();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, BuddhistEntity>
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where(function ($idQuery) use ($search): void {
                    $searchId = trim((string) $search, '%');
                    if (is_numeric($searchId)) {
                        $idQuery->where('id', (int) $searchId);
                    }
                })
                    ->orWhere('dharma_name', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('refuge_master', 'like', "%{$search}%");
            });
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = [
            'id', 'full_name', 'dharma_name', 'date_of_birth',
            'refuge_date', 'member_status', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = $this->resolvePerPage($filters);

        return $query->paginate($perPage)
            ->through(fn (BuddhistModel $model): BuddhistEntity => $this->mapToEntity($model));
    }
}
