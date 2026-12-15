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
            'has_taken_refuge' => $entity->getHasTakenRefuge(),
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
            'has_taken_refuge' => $entity->getHasTakenRefuge(),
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
            userId: $model->user_id,
            dharmaName: $model->dharma_name,
            fullName: $model->full_name,
            dateOfBirth: $this->parseCarbon($model->date_of_birth),
            gender: $model->gender,
            address: $model->address,
            city: $model->city,
            ward: $model->ward,
            hasTakenRefuge: (bool) $model->has_taken_refuge,
            refugeDate: $this->parseCarbon($model->refuge_date),
            refugeMaster: $model->refuge_master,
            refugeCertificateNumber: $model->refuge_certificate_number,
            occupation: $model->occupation,
            educationLevel: $model->education_level,
            volunteerSkills: $model->volunteer_skills,
            urlQualification: $model->url_qualification,
            memberStatus: $model->member_status,
            deletedAt: $this->parseCarbon($model->deleted_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by,
            createdName: $model->creator?->username ?? $model->creator?->name ?? null,
            updatedName: $model->updater?->username ?? $model->updater?->name ?? null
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
            $search = trim((string) $filters['search']);
            $likePattern = '%'.mb_strtolower($search).'%';
            $query->where(function ($subQuery) use ($likePattern): void {
                $subQuery->whereRaw('LOWER(dharma_name) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(full_name) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(address) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(city) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(ward) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(refuge_master) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(refuge_certificate_number) like ?', [$likePattern])
                    ->orWhereRaw('LOWER(occupation) like ?', [$likePattern]);
            });
        }

        $sortBy = $filters['sort_by'] ?? 'updated_at';
        $sortDir = ($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $allowedSorts = [
            'full_name',
            'dharma_name',
            'date_of_birth',
            'refuge_date',
            'member_status',
            'created_at',
            'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('updated_at', 'desc');
        }

        $perPage = $this->resolvePerPage($filters);

        return $query->paginate($perPage)
            ->through(fn (BuddhistModel $model): BuddhistEntity => $this->mapToEntity($model));
    }
}
