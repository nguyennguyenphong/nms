<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleAbbot as TempleAbbotModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleAbbotRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleAbbot as TempleAbbotEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;


class TempleAbbotRepositoryImpl implements TempleAbbotRepositoryInterface
{
    protected TempleAbbotModel $model;

    public function __construct(TempleAbbotModel $model)
    {
        $this->model = $model;
    }

    public function getAll(): array
    {
        /** @var Collection<int, TempleAbbotModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleAbbotModel $model): TempleAbbotEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(TempleAbbotEntity $entity): TempleAbbotEntity
    {
        if ($entity->getIsCurrent() === true) {
            $this->model->query()->update(['is_current' => false]);
        }

        $model = $this->model->create([
            'dharma_name' => $entity->getDharmaName(),
            'han_nom_name' => $entity->getHanNomName(),
            'full_name' => $entity->getFullName(),
            'date_of_birth' => $entity->getDateOfBirth(),
            'date_of_death' => $entity->getDateOfDeath(),
            'ordination_year' => $entity->getOrdinationYear(),
            'tenure' => $entity->getTenure(),
            'tenure_start_year' => $entity->getTenureStartYear(),
            'tenure_end_year' => $entity->getTenureEndYear(),
            'is_current' => $entity->getIsCurrent(),
            'education' => $entity->getEducation(),
            'lineage_sect' => $entity->getLineageSect(),
            'teacher_name' => $entity->getTeacherName(),
            'monastic_id' => $entity->getMonasticId(),
            'home_town' => $entity->getHomeTown(),
            'achievements' => $entity->getAchievements(),
            'note' => $entity->getNote(),
            'is_published' => $entity->getIsPublished(),
            'status' => $entity->getStatus(),
            'avatar' => $entity->getAvatar(),
            'display_order' => $entity->getDisplayOrder(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleAbbotEntity
    {
        $model = $this->model->query()->with(['creator', 'updater'])->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleAbbot not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleAbbotEntity $entity): TempleAbbotEntity
    {
        // Read the current version using the entity ID for the optimistic-lock check.
        $record = $this->model->query()
            ->select(['id', 'version'])
            ->where('id', $entity->getId())
            ->first();

        if ($record === null) {
            throw new NotFoundException('TempleAbbot not found with ID: '.$entity->getId());
        }

        $internalId = $record->id;
        $dbVersion = (int) $record->version;
        $expectedVersion = $entity->getVersion();

        // Perform optimistic lock check
        if ($dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'The record has been updated by another request. Please reload the page and try again.'
            );
        }

        if ($entity->getIsCurrent() === true) {
            $this->model->query()->where('id', '!=', $internalId)->update(['is_current' => false]);
        }

        // Perform update using the internal ID, incrementing the version atomically
        $updatedRows = $this->model->query()
            ->where('id', $internalId)
            ->where('version', $expectedVersion)
            ->update([
                'dharma_name' => $entity->getDharmaName(),
                'han_nom_name' => $entity->getHanNomName(),
                'full_name' => $entity->getFullName(),
                'date_of_birth' => $entity->getDateOfBirth(),
                'date_of_death' => $entity->getDateOfDeath(),
                'ordination_year' => $entity->getOrdinationYear(),
                'tenure' => $entity->getTenure(),
                'tenure_start_year' => $entity->getTenureStartYear(),
                'tenure_end_year' => $entity->getTenureEndYear(),
                'is_current' => $entity->getIsCurrent(),
                'education' => $entity->getEducation(),
                'lineage_sect' => $entity->getLineageSect(),
                'teacher_name' => $entity->getTeacherName(),
                'monastic_id' => $entity->getMonasticId(),
                'home_town' => $entity->getHomeTown(),
                'achievements' => $entity->getAchievements(),
                'note' => $entity->getNote(),
                'is_published' => $entity->getIsPublished(),
                'status' => $entity->getStatus(),
                'avatar' => $entity->getAvatar(),
                'display_order' => $entity->getDisplayOrder(),
                'updated_by' => $entity->getUpdatedBy(),
                'version' => $expectedVersion + 1,
                'updated_at' => now(),
            ]);

        if ($updatedRows === 0) {
            throw new ConcurrencyException(
                'The record has been updated by another request. Please reload the page and try again.'
            );
        }

        // Retrieve the updated model by internal ID
        $updatedModel = $this->model->query()->findOrFail($internalId);

        return $this->mapToEntity($updatedModel);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('TempleAbbot with identifier not found');
        }

        return true;
    }

    private function mapToEntity(TempleAbbotModel $m): TempleAbbotEntity
    {
        return new TempleAbbotEntity(
            id: $m->id,
            dharma_name: $m->dharma_name,
            han_nom_name: $m->han_nom_name,
            full_name: $m->full_name,
            date_of_birth: $m->date_of_birth,
            date_of_death: $m->date_of_death,
            ordination_year: $m->ordination_year,
            tenure: $m->tenure,
            tenure_start_year: $m->tenure_start_year,
            tenure_end_year: $m->tenure_end_year,
            is_current: $m->is_current ?? false,
            achievements: $m->achievements,
            note: $m->note,
            education: $m->education,
            lineage_sect: $m->lineage_sect,
            teacher_name: $m->teacher_name,
            monastic_id: $m->monastic_id,
            home_town: $m->home_town,
            is_published: $m->is_published,
            status: $m->status ?? 0,
            avatar: $m->avatar,
            display_order: $m->display_order,
            version: (int) ($m->version ?? 1),
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->name ?? $m->creator?->full_name ?? $m->creator?->username ?? null,
            updated_name: $m->updater?->name ?? $m->updater?->full_name ?? $m->updater?->username ?? null,
        );
    }

    public function findByDisplayOrder(int $displayOrder): ?TempleAbbotEntity
    {
        $model = $this->model->query()->with(['creator', 'updater'])->where('display_order', $displayOrder)->first();

        return $model ? $this->mapToEntity($model) : null;
    }

    public function getTotalBiographies(): int
    {
        return $this->model->query()->count('*');
    }

    public function getTotalDeletedData(): int
    {
        return $this->model->onlyTrashed()->count('*');
    }

    public function getTotalHiddenData(): int
    {
        return $this->model->query()->where('is_published', false)->count('*');
    }

    public function getMaxDisplayOrder(): int
    {
        return (int) ($this->model->query()->max('display_order') ?? 0);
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
                    ->orWhere('han_nom_name', 'like', "%{$search}%")
                    ->orWhere('tenure', 'like', "%{$search}%");
            });
        }

        $sortBy = $filters['sort_by'] ?? 'display_order';
        $sortDir = $filters['sort_dir'] ?? 'asc';

        $allowedSorts = [
            'id', 'id', 'dharma_name', 'full_name', 'date_of_birth',
            'tenure', 'tenure_start_year', 'is_current', 'is_published', 'display_order', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('display_order', 'asc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate($perPage)
            ->through(fn (TempleAbbotModel $m) => $this->mapToEntity($m));
    }
}
