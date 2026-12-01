<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\CharityActivity as CharityActivityModel;
use App\Modules\Admin\Application\Contracts\Repositories\CharityActivityRepositoryInterface;
use App\Modules\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class CharityActivityRepositoryImpl
 *
 * Eloquent implementation of CharityActivityRepositoryInterface with optimistic concurrency control.
 */
class CharityActivityRepositoryImpl implements CharityActivityRepositoryInterface
{
    private const RELATIONS = ['fund', 'creator', 'updater', 'contentSetting', 'tags'];

    protected CharityActivityModel $model;

    public function __construct(CharityActivityModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return CharityActivityEntity[]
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
            ->map(fn (CharityActivityModel $model): CharityActivityEntity =>
                $this->mapToEntity($model)
            )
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
            ->first();

        if ($model === null) {
            throw new NotFoundException('CharityActivity not found with ID: '.$entity->getId());
        }

        $internalId = $model->id;
        $dbVersion = (int) ($model->version ?? 1);
        $expectedVersion = $entity->getVersion();

        // Perform memory-level optimistic lock check
        if ($dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'The record has been updated by another request. Please reload the page and try again.'
            );
        }

        // 2. Perform atomic database-level update check
        $affected = $this->model->query()
            ->where('id', $internalId)
            ->where('version', $expectedVersion)
            ->update(['version' => $expectedVersion + 1]);

        if ($affected === 0) {
            throw new ConcurrencyException(
                'The record has been updated by another request. Please reload the page and try again.'
            );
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

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(self::RELATIONS);

        if (! empty($filters['search'])) {
            $search = '%'.trim($filters['search']).'%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                    ->orWhere('description', 'like', $search)
                    ->orWhere(function ($idQuery) use ($search): void {
                        $searchId = trim((string) $search, '%');
                        if (is_numeric($searchId)) {
                            $idQuery->where('id', (int) $searchId);
                        }
                    });
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['fund_id'])) {
            $query->where('fund_id', $filters['fund_id']);
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = ['id', 'id', 'title', 'status', 'start_date', 'end_date', 'target_amount', 'raised_amount', 'address', 'created_by', 'updated_by', 'created_at', 'updated_at'];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate($perPage)
            ->through(fn (CharityActivityModel $m) => $this->mapToEntity($m));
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
        if ($expectedVersion !== null && $dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'The record has been updated by another request. Please reload the page and try again.'
            );
        }

        $newVersion = ($expectedVersion ?? $dbVersion) + 1;

        if ($expectedVersion !== null) {
            $affected = $this->model->query()
                ->where('id', $model->id)
                ->where('version', $expectedVersion)
                ->update(['version' => $newVersion]);

            if ($affected === 0) {
                throw new ConcurrencyException(
                    'The record has been updated by another request. Please reload the page and try again.'
                );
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
    private function mapToEntity(CharityActivityModel $m): CharityActivityEntity
    {
        $contentSetting = null;
        if ($m->relationLoaded('contentSetting') && $m->contentSetting) {
            $contentSetting = $m->contentSetting->toArray();
        }

        return new CharityActivityEntity(
            id: $m->id,
            fund_id: $m->fund_id,
            title: $m->title,
            slug: $m->slug ?? '',
            description: $m->description,
            content: $m->content,
            start_date: $m->start_date,
            end_date: $m->end_date,
            target_amount: $m->target_amount ? (float) $m->target_amount : null,
            raised_amount: $m->raised_amount ? (float) $m->raised_amount : 0.0,
            status: $m->status,
            thumbnail: $m->thumbnail,
            banner: $m->banner,
            content_setting: $contentSetting,
            version: (int) ($m->version ?? 1),
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->username ?? $m->creator?->name ?? null,
            updated_name: $m->updater?->username ?? $m->updater?->name ?? null,
            fund_name: $m->fund?->fund_name,
            type: $m->type ?? 'difficult_circumstances',
            address: $m->address,
            tags: $m->relationLoaded('tags') ? $m->tags->map(fn ($t) => [
                'id' => $t->id,
                'name' => $t->name,
                'slug' => $t->slug,
            ])->all() : null
        );
    }
}
