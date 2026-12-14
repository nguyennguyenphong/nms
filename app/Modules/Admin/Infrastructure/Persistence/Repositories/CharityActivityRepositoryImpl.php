<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\CharityActivity as CharityActivityModel;
use App\Modules\Admin\Application\Contracts\Repositories\CharityActivityRepositoryInterface;
use App\Modules\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class CharityActivityRepositoryImpl
 *
 * Eloquent implementation of CharityActivityRepositoryInterface with optimistic concurrency control.
 */
class CharityActivityRepositoryImpl extends BaseRepository implements CharityActivityRepositoryInterface
{
    protected const CONCURRENCY_MESSAGE = 'The record has been updated by another request. Please reload the page and try again.';

    private const RELATIONS = ['fund', 'creator', 'updater', 'contentSetting', 'tags'];

    protected CharityActivityModel $model;

    protected CharityActivityQueryHelper $queryHelper;

    public function __construct(CharityActivityModel $model, CharityActivityQueryHelper $queryHelper)
    {
        $this->model = $model;
        $this->queryHelper = $queryHelper;
    }

    /**
     * @return array<int, CharityActivityEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, CharityActivityModel> $models */
        $models = $this->model
            ->newQuery()
            ->with(self::RELATIONS)
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (CharityActivityModel $model): CharityActivityEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(CharityActivityEntity $entity): CharityActivityEntity
    {
        $model = $this->model->create([
            'slug' => $entity->getSlug() ?: null,
            'fund_id' => $entity->getFundId(),
            'type' => $entity->getType(),
            'title' => $entity->getTitle(),
            'description' => $entity->getDescription(),
            'content' => $entity->getContent(),
            'start_date' => $entity->getStartDate(),
            'end_date' => $entity->getEndDate(),
            'target_amount' => $entity->getTargetAmount(),
            'raised_amount' => $entity->getRaisedAmount(),
            'address' => $entity->getAddress(),
            'status' => $entity->getStatus(),
            'thumbnail' => $entity->getThumbnail(),
            'banner' => $entity->getBanner(),
            'version' => 1,
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): CharityActivityEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('CharityActivity not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(CharityActivityEntity $entity): CharityActivityEntity
    {
        // 1. Fetch existing record to verify current version
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $entity->getId())
            ->lockForUpdate()
            ->first();

        if ($model === null) {
            throw new NotFoundException('CharityActivity not found with ID: '.$entity->getId());
        }

        $internalId = $model->id;
        $dbVersion = (int) ($model->version ?? 1);
        $expectedVersion = $entity->getVersion();

        // Perform memory-level optimistic lock check
        $this->assertOptimisticLock($dbVersion, $expectedVersion);

        // 2. Perform atomic database-level update check
        $affected = $this->model->query()
            ->where('id', $internalId)
            ->where('version', $expectedVersion)
            ->update(['version' => $expectedVersion + 1]);

        if ($affected === 0) {
            throw new ConcurrencyException(static::CONCURRENCY_MESSAGE);
        }

        // 3. Update model attributes and save to trigger Eloquent lifecycle events for CharityActivityObserver
        $model->fill([
            'fund_id' => $entity->getFundId(),
            'type' => $entity->getType(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'content' => $entity->getContent(),
            'start_date' => $entity->getStartDate(),
            'end_date' => $entity->getEndDate(),
            'target_amount' => $entity->getTargetAmount(),
            'address' => $entity->getAddress(),
            'status' => $entity->getStatus(),
            'thumbnail' => $entity->getThumbnail(),
            'banner' => $entity->getBanner(),
            'version' => $expectedVersion + 1,
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();
        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('CharityActivity with identifier not found');
        }

        return (bool) $model->delete();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, CharityActivityEntity>
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(self::RELATIONS);

        if (! empty($filters['search'])) {
            $this->queryHelper->applySearchFilter($query, (string) $filters['search']);
        }

        $this->queryHelper->applyFilters($query, $filters);
        $this->queryHelper->applySorting($query, $filters);

        $perPage = $this->resolvePerPage($filters);
        $page = $this->resolvePage($filters);

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (CharityActivityModel $model): CharityActivityEntity => $this->mapToEntity($model));
    }

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        $row = $this->model->query()
            ->withTrashed()
            ->selectRaw("
                COUNT(CASE WHEN deleted_at IS NULL THEN 1 END) as total,
                COUNT(CASE WHEN deleted_at IS NULL AND status IN ('ongoing', 'planned') THEN 1 END) as active,
                COUNT(CASE WHEN deleted_at IS NULL AND status = 'cancelled' THEN 1 END) as hidden,
                COUNT(CASE WHEN deleted_at IS NOT NULL THEN 1 END) as deleted
            ")
            ->first();

        return [
            'total' => (int) ($row->total ?? 0),
            'active' => (int) ($row->active ?? 0),
            'hidden' => (int) ($row->hidden ?? 0),
            'deleted' => (int) ($row->deleted ?? 0),
        ];
    }

    public function getTotalActivities(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalDeletedData(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getTotalHiddenData(): int
    {
        return $this->model->query()->where('status', 'cancelled')->count();
    }

    public function quickStatusUpdate(int $id, string $status, ?int $userId, ?int $expectedVersion = null): CharityActivityEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('CharityActivity not found with ID: '.$id);
        }

        $dbVersion = (int) ($model->version ?? 1);
        if ($expectedVersion !== null) {
            $this->assertOptimisticLock($dbVersion, $expectedVersion);
        }

        $newVersion = ($expectedVersion ?? $dbVersion) + 1;

        if ($expectedVersion !== null) {
            $affected = $this->model->query()
                ->where('id', $model->id)
                ->where('version', $expectedVersion)
                ->update(['version' => $newVersion]);

            if ($affected === 0) {
                throw new ConcurrencyException(static::CONCURRENCY_MESSAGE);
            }
        }

        $model->fill([
            'status' => $status,
            'updated_by' => $userId,
            'version' => $newVersion,
        ]);
        $model->save();
        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    /**
     * Map an Eloquent model instance to an immutable Domain Entity.
     */
    private function mapToEntity(CharityActivityModel $model): CharityActivityEntity
    {
        $contentSetting = null;
        if ($model->relationLoaded('contentSetting') && $model->contentSetting) {
            $contentSetting = $model->contentSetting->toArray();
        }

        return new CharityActivityEntity(
            id: $model->id,
            fund_id: $model->fund_id,
            title: $model->title,
            slug: $model->slug ?? '',
            description: $model->description,
            content: $model->content,
            start_date: $model->start_date,
            end_date: $model->end_date,
            target_amount: $model->target_amount ? (float) $model->target_amount : null,
            raised_amount: $model->raised_amount ? (float) $model->raised_amount : 0.0,
            status: $model->status,
            thumbnail: $model->thumbnail,
            banner: $model->banner,
            content_setting: $contentSetting,
            version: (int) ($model->version ?? 1),
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by,
            created_name: $model->creator?->username ?? $model->creator?->name ?? null,
            updated_name: $model->updater?->username ?? $model->updater?->name ?? null,
            fund_name: $model->fund?->fund_name,
            type: $model->type ?? 'difficult_circumstances',
            address: $model->address,
            tags: $model->relationLoaded('tags') ? $model->tags->map(fn ($tag) => [
                'id' => $tag->id,
                'name' => $tag->name,
                'slug' => $tag->slug,
            ])->all() : null
        );
    }
}
