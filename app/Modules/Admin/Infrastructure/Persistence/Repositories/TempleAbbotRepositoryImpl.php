<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleAbbot as TempleAbbotModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleAbbotRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleAbbot as TempleAbbotEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\Concerns\ProvidesSoftDeleteStats;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleAbbotRepositoryImpl extends BaseRepository implements TempleAbbotRepositoryInterface
{
    use ProvidesSoftDeleteStats;

    protected const CONCURRENCY_MESSAGE = 'The record has been updated by another request. Please reload the page and try again.';

    public function __construct(
        protected TempleAbbotModel $model
    ) {}

    /**
     * @return array<int, TempleAbbotEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, TempleAbbotModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleAbbotModel $model): TempleAbbotEntity => $this->mapToEntity($model))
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
        $this->assertOptimisticLock($dbVersion, $expectedVersion);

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
            throw new ConcurrencyException(static::CONCURRENCY_MESSAGE);
        }

        // Retrieve the updated model by internal ID
        $updatedModel = $this->model->query()->with(['creator', 'updater'])->findOrFail($internalId);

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

    private function mapToEntity(TempleAbbotModel $model): TempleAbbotEntity
    {
        return new TempleAbbotEntity(
            id: $model->id,
            dharmaName: $model->dharma_name,
            hanNomName: $model->han_nom_name,
            fullName: $model->full_name,
            dateOfBirth: $model->date_of_birth,
            dateOfDeath: $model->date_of_death,
            ordinationYear: $model->ordination_year,
            tenure: $model->tenure,
            tenureStartYear: $model->tenure_start_year,
            tenureEndYear: $model->tenure_end_year,
            isCurrent: $model->is_current ?? false,
            achievements: $model->achievements,
            note: $model->note,
            education: $model->education,
            lineageSect: $model->lineage_sect,
            teacherName: $model->teacher_name,
            monasticId: $model->monastic_id,
            homeTown: $model->home_town,
            isPublished: $model->is_published,
            status: $model->status ?? 0,
            avatar: $model->avatar,
            displayOrder: $model->display_order,
            version: (int) ($model->version ?? 1),
            deletedAt: $this->parseCarbon($model->deleted_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by,
            createdName: $model->creator?->name ?? $model->creator?->full_name ?? $model->creator?->username ?? null,
            updatedName: $model->updater?->name ?? $model->updater?->full_name ?? $model->updater?->username ?? null,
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

    public function getTotalRecords(): int
    {
        return $this->model->query()->count('*');
    }

    public function getTotalHiddenData(): int
    {
        return $this->model->query()->where('is_published', false)->count('*');
    }

    /**
     * @return array{total: int, current: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        $row = $this->model->query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN is_current IS TRUE THEN 1 ELSE 0 END) as current_count')
            ->selectRaw('SUM(CASE WHEN is_published IS FALSE THEN 1 ELSE 0 END) as hidden_count')
            ->first();

        return [
            'total' => (int) ($row?->total ?? 0),
            'current' => (int) ($row?->current_count ?? 0),
            'hidden' => (int) ($row?->hidden_count ?? 0),
            'deleted' => $this->getTotalDeletedData(),
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

        if (! empty($filters['search'])) {
            $rawSearch = trim((string) $filters['search']);
            $escaped = str_replace(['\\', '%'], ['\\\\', '\\%'], $rawSearch);
            $pattern = '%'.$escaped.'%';

            $query->where(function ($subQuery) use ($pattern): void {
                $subQuery->whereRaw('LOWER(dharma_name) like LOWER(?)', [$pattern])
                    ->orWhereRaw('LOWER(full_name) like LOWER(?)', [$pattern])
                    ->orWhereRaw('LOWER(han_nom_name) like LOWER(?)', [$pattern])
                    ->orWhereRaw('LOWER(tenure) like LOWER(?)', [$pattern])
                    ->orWhereRaw('LOWER(lineage_sect) like LOWER(?)', [$pattern])
                    ->orWhereRaw('LOWER(teacher_name) like LOWER(?)', [$pattern])
                    ->orWhereRaw('LOWER(home_town) like LOWER(?)', [$pattern])
                    ->orWhereRaw('LOWER(education) like LOWER(?)', [$pattern])
                    ->orWhereHas('creator', function ($creatorQuery) use ($pattern): void {
                        $creatorQuery->whereRaw('LOWER(username) like LOWER(?)', [$pattern])
                            ->orWhereRaw('LOWER(email) like LOWER(?)', [$pattern]);
                    })
                    ->orWhereHas('updater', function ($updaterQuery) use ($pattern): void {
                        $updaterQuery->whereRaw('LOWER(username) like LOWER(?)', [$pattern])
                            ->orWhereRaw('LOWER(email) like LOWER(?)', [$pattern]);
                    });
            });
        }

        $sortBy = $filters['sort_by'] ?? 'updated_at';
        $sortDir = ($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $allowedSorts = [
            'id', 'dharma_name', 'full_name', 'date_of_birth',
            'tenure', 'tenure_start_year', 'is_current', 'is_published', 'display_order', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('updated_at', 'desc');
        }

        if ($sortBy !== 'id') {
            $query->orderBy('id', 'desc');
        }

        $perPage = $this->resolvePerPage($filters);
        $page = $this->resolvePage($filters);

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (TempleAbbotModel $model): TempleAbbotEntity => $this->mapToEntity($model));
    }
}
