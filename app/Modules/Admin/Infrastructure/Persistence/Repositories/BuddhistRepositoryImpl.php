<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Buddhist as BuddhistModel;
use App\Modules\Admin\Application\Contracts\Repositories\BuddhistRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Buddhist as BuddhistEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;


class BuddhistRepositoryImpl implements BuddhistRepositoryInterface
{
    protected BuddhistModel $model;

    public function __construct(BuddhistModel $model)
    {
        $this->model = $model;
    }

    /** @return BuddhistEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, BuddhistModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (BuddhistModel $model): BuddhistEntity =>
                $this->mapToEntity($model)
            )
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

    private function mapToEntity(BuddhistModel $m): BuddhistEntity
    {
        return new BuddhistEntity(
            id: $m->id,
            user_id: $m->user_id,
            dharma_name: $m->dharma_name,
            full_name: $m->full_name,
            date_of_birth: $m->date_of_birth ? Carbon::parse($m->date_of_birth) : null,
            gender: $m->gender,
            address: $m->address,
            city: $m->city,
            ward: $m->ward,
            refuge_date: $m->refuge_date ? Carbon::parse($m->refuge_date) : null,
            refuge_master: $m->refuge_master,
            refuge_certificate_number: $m->refuge_certificate_number,
            occupation: $m->occupation,
            education_level: $m->education_level,
            volunteer_skills: $m->volunteer_skills,
            url_qualification: $m->url_qualification,
            member_status: $m->member_status,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->name ?? null,
            updated_name: $m->updater?->name ?? null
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

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where(function ($idQuery) use ($search): void {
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
            'id', 'id', 'full_name', 'dharma_name', 'date_of_birth',
            'refuge_date', 'member_status', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate($perPage)
            ->through(fn (BuddhistModel $m) => $this->mapToEntity($m));
    }
}
