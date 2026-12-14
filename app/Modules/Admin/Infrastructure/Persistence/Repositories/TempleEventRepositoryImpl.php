<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleEvent as TempleEventModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleEventRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleEventRepositoryImpl extends BaseRepository implements TempleEventRepositoryInterface
{
    private const RELATIONS = ['creator', 'updater', 'category', 'contentSetting', 'tags'];

    public function __construct(
        protected TempleEventModel $model,
        protected TempleEventQueryHelper $queryHelper
    ) {}

    /**
     * @return array<int, TempleEventEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, TempleEventModel> $models */
        $models = $this->model
            ->newQuery()
            ->with(self::RELATIONS)
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleEventModel $model): TempleEventEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(TempleEventEntity $entity): TempleEventEntity
    {
        $model = $this->model->create([
            'event_category_id' => $entity->getEventCategoryId(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'content' => $entity->getContent(),
            'event_type' => $entity->getEventType(),
            'location' => $entity->getLocation(),
            'map_latitude' => $entity->getMapLatitude(),
            'map_longitude' => $entity->getMapLongitude(),
            'start_date' => $entity->getStartDate()?->toDateTimeString(),
            'end_date' => $entity->getEndDate()?->toDateTimeString(),
            'requires_approval' => $entity->getRequiresApproval(),
            'requires_registration' => $entity->getRequiresRegistration(),
            'max_participants' => $entity->getMaxParticipants(),
            'current_participants' => $entity->getCurrentParticipants(),
            'status' => $entity->getStatus(),
            'contact_person' => $entity->getContactPerson(),
            'contact_phone' => $entity->getContactPhone(),
            'contact_email' => $entity->getContactEmail(),
            'view_count' => $entity->getViewCount() ?? 0,
            'thumbnail' => $entity->getThumbnail(),
            'banner' => $entity->getBanner(),
            'version' => 1,
            'created_by' => $entity->getAudit()->getCreatedBy(),
            'updated_by' => $entity->getAudit()->getUpdatedBy(),
        ]);

        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleEventEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleEvent not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleEventEntity $entity): TempleEventEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $entity->getId())
            ->lockForUpdate()
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleEvent not found with ID: '.$entity->getId());
        }

        $internalId = $model->id;
        $dbVersion = (int) ($model->version ?? 1);
        $expectedVersion = $entity->getVersion();

        $this->assertOptimisticLock($dbVersion, $expectedVersion);

        $affected = $this->model->query()
            ->where('id', $internalId)
            ->where('version', $expectedVersion)
            ->update(['version' => $expectedVersion + 1]);

        if ($affected === 0) {
            throw new ConcurrencyException(static::CONCURRENCY_MESSAGE);
        }

        $model->fill([
            'event_category_id' => $entity->getEventCategoryId(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'content' => $entity->getContent(),
            'event_type' => $entity->getEventType(),
            'location' => $entity->getLocation(),
            'map_latitude' => $entity->getMapLatitude(),
            'map_longitude' => $entity->getMapLongitude(),
            'start_date' => $entity->getStartDate()?->toDateTimeString(),
            'end_date' => $entity->getEndDate()?->toDateTimeString(),
            'requires_approval' => $entity->getRequiresApproval(),
            'requires_registration' => $entity->getRequiresRegistration(),
            'max_participants' => $entity->getMaxParticipants(),
            'current_participants' => $entity->getCurrentParticipants(),
            'status' => $entity->getStatus(),
            'contact_person' => $entity->getContactPerson(),
            'contact_phone' => $entity->getContactPhone(),
            'contact_email' => $entity->getContactEmail(),
            'view_count' => $entity->getViewCount() ?? 0,
            'thumbnail' => $entity->getThumbnail(),
            'banner' => $entity->getBanner(),
            'version' => $expectedVersion + 1,
            'updated_by' => $entity->getAudit()->getUpdatedBy(),
        ]);
        $model->save();
        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleEvent with identifier not found: '.$id);
        }

        return (bool) $model->delete();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(self::RELATIONS);

        if (! empty($filters['search'])) {
            $this->queryHelper->applySearchFilter($query, (string) $filters['search']);
        }

        $this->queryHelper->applySorting($query, $filters);

        $perPage = $this->resolvePerPage($filters);

        return $query->paginate($perPage)
            ->through(fn (TempleEventModel $model): TempleEventEntity => $this->mapToEntity($model));
    }

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array
    {
        $row = $this->model->query()
            ->withTrashed()
            ->selectRaw('
                COUNT(CASE WHEN deleted_at IS NULL THEN 1 END) as total,
                COUNT(CASE WHEN deleted_at IS NULL AND status = \'published\' THEN 1 END) as active,
                COUNT(CASE WHEN deleted_at IS NULL AND status = \'draft\' THEN 1 END) as hidden,
                COUNT(CASE WHEN deleted_at IS NOT NULL THEN 1 END) as deleted
            ')
            ->first();

        return [
            'total' => (int) ($row->total ?? 0),
            'active' => (int) ($row->active ?? 0),
            'hidden' => (int) ($row->hidden ?? 0),
            'deleted' => (int) ($row->deleted ?? 0),
        ];
    }

    private function mapToEntity(TempleEventModel $model): TempleEventEntity
    {
        $contentSetting = null;
        if ($model->relationLoaded('contentSetting') && $model->contentSetting) {
            $contentSetting = $model->contentSetting->toArray();
        }

        return TempleEventEntity::reconstitute([
            'id' => $model->id,
            'event_category_id' => $model->event_category_id,
            'title' => $model->title,
            'slug' => $model->slug,
            'description' => $model->description,
            'content' => $model->content,
            'event_type' => $model->event_type,
            'location' => $model->location,
            'map_latitude' => $model->map_latitude,
            'map_longitude' => $model->map_longitude,
            'start_date' => $model->start_date,
            'end_date' => $model->end_date,
            'requires_approval' => (bool) $model->requires_approval,
            'requires_registration' => (bool) $model->requires_registration,
            'max_participants' => $model->max_participants,
            'current_participants' => $model->current_participants,
            'status' => $model->status,
            'contact_person' => $model->contact_person,
            'contact_phone' => $model->contact_phone,
            'contact_email' => $model->contact_email,
            'view_count' => $model->view_count,
            'thumbnail' => $model->thumbnail,
            'banner' => $model->banner,
            'content_setting' => $contentSetting,
            'version' => (int) ($model->version ?? 1),
            'deleted_at' => $model->deleted_at,
            'created_at' => $model->created_at,
            'updated_at' => $model->updated_at,
            'created_by' => $model->created_by,
            'updated_by' => $model->updated_by,
            'created_name' => $model->creator?->username ?? $model->creator?->name,
            'updated_name' => $model->updater?->username ?? $model->updater?->name,
            'category_name' => $model->category?->event_category_name,
            'tags' => $model->relationLoaded('tags')
                ? $model->tags->map(static fn ($tag): array => [
                    'id' => (int) $tag->id,
                    'name' => (string) $tag->name,
                    'slug' => (string) $tag->slug,
                ])->values()->all()
                : [],
        ]);
    }

    public function findBySortOrder(int $sortOrder): ?TempleEventEntity
    {
        return null;
    }

    public function getTotalEvents(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalActiveEvents(): int
    {
        return $this->model->query()->where('status', 'published')->count();
    }

    public function getTotalDeletedEvents(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getTotalHiddenEvents(): int
    {
        return $this->model->query()->where('status', 'draft')->count();
    }
}
