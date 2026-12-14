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

    private function mapToEntity(TempleAbbotModel $model): TempleAbbotEntity
    {
        return new TempleAbbotEntity(
            id: $model->id,
            dharma_name: $model->dharma_name,
            han_nom_name: $model->han_nom_name,
            full_name: $model->full_name,
            date_of_birth: $model->date_of_birth,
            date_of_death: $model->date_of_death,
            ordination_year: $model->ordination_year,
            tenure: $model->tenure,
            tenure_start_year: $model->tenure_start_year,
            tenure_end_year: $model->tenure_end_year,
            is_current: $model->is_current ?? false,
            achievements: $model->achievements,
            note: $model->note,
            education: $model->education,
            lineage_sect: $model->lineage_sect,
            teacher_name: $model->teacher_name,
            monastic_id: $model->monastic_id,
            home_town: $model->home_town,
            is_published: $model->is_published,
            status: $model->status ?? 0,
            avatar: $model->avatar,
            display_order: $model->display_order,
            version: (int) ($model->version ?? 1),
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by,
            created_name: $model->creator?->name ?? $model->creator?->full_name ?? $model->creator?->username ?? null,
            updated_name: $model->updater?->name ?? $model->updater?->full_name ?? $model->updater?->username ?? null,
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

    public function getTotalHiddenData(): int
    {
        return $this->model->query()->where('is_published', false)->count('*');
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['creator', 'updater']);

        if (! empty($filters['search'])) {
            $search = (string) $filters['search'];
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where(function ($idQuery) use ($search): void {
                    $searchId = trim($search, '%');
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
            'id', 'dharma_name', 'full_name', 'date_of_birth',
            'tenure', 'tenure_start_year', 'is_current', 'is_published', 'display_order', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('display_order', 'asc');
        }

        $perPage = $this->resolvePerPage($filters);

        return $query->paginate($perPage)
            ->through(fn (TempleAbbotModel $model): TempleAbbotEntity => $this->mapToEntity($model));
    }
}
