<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleEvent as TempleEventModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleEventRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleEvent as TempleEventEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TempleEventRepositoryImpl implements TempleEventRepositoryInterface
{
    private const RELATIONS = ['creator', 'updater', 'category', 'contentSetting', 'tags'];

    protected TempleEventModel $model;

    protected TempleEventQueryHelper $queryHelper;

    public function __construct(TempleEventModel $model, TempleEventQueryHelper $queryHelper)
    {
        $this->model = $model;
        $this->queryHelper = $queryHelper;
    }

    public function getAll(): array
    {
        /** @var Collection<int, TempleEventModel> $models */
        $models = $this->model
            ->newQuery()
            ->with(self::RELATIONS)
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleEventModel $model): TempleEventEntity => $this->mapToEntity($model)
            )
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
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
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

        if ($dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Data has been updated by another session. Please reload and try again.'
            );
        }

        $affected = $this->model->query()
            ->where('id', $internalId)
            ->where('version', $expectedVersion)
            ->update(['version' => $expectedVersion + 1]);

        if ($affected === 0) {
            throw new ConcurrencyException(
                'Data has been updated by another session. Please reload and try again.'
            );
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
            throw new NotFoundException('TempleEvent with identifier not found: '.$id);
        }

        return (bool) $model->delete();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(self::RELATIONS);

        if (! empty($filters['search'])) {
            $this->queryHelper->applySearchFilter($query, (string) $filters['search']);
        }

        $this->queryHelper->applySorting($query, $filters);

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate($perPage)
            ->through(fn (TempleEventModel $m) => $this->mapToEntity($m));
    }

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

    private function mapToEntity(TempleEventModel $m): TempleEventEntity
    {
        $contentSetting = null;
        if ($m->relationLoaded('contentSetting') && $m->contentSetting) {
            $contentSetting = $m->contentSetting->toArray();
        }

        return new TempleEventEntity(
            id: $m->id,
            event_category_id: $m->event_category_id,
            title: $m->title,
            slug: $m->slug,
            description: $m->description,
            content: $m->content,
            event_type: $m->event_type,
            location: $m->location,
            map_latitude: $m->map_latitude,
            map_longitude: $m->map_longitude,
            start_date: $m->start_date ? Carbon::parse($m->start_date) : null,
            end_date: $m->end_date ? Carbon::parse($m->end_date) : null,
            requires_approval: (bool) $m->requires_approval,
            requires_registration: (bool) $m->requires_registration,
            max_participants: $m->max_participants,
            current_participants: $m->current_participants,
            status: $m->status,
            contact_person: $m->contact_person,
            contact_phone: $m->contact_phone,
            contact_email: $m->contact_email,
            view_count: $m->view_count,
            thumbnail: $m->thumbnail,
            banner: $m->banner,
            content_setting: $contentSetting,
            version: (int) ($m->version ?? 1),
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->username ?? $m->creator?->name,
            updated_name: $m->updater?->username ?? $m->updater?->name,
            category_name: $m->category?->event_category_name,
            tags: $m->relationLoaded('tags')
                ? $m->tags->map(static fn ($tag): array => [
                    'id' => (int) $tag->id,
                    'name' => (string) $tag->name,
                    'slug' => (string) $tag->slug,
                ])->values()->all()
                : [],
        );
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
