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
use Illuminate\Support\Str;

class TempleEventRepositoryImpl implements TempleEventRepositoryInterface
{
    private const RELATIONS = ['creator', 'updater', 'category', 'contentSetting'];

    protected TempleEventModel $model;

    public function __construct(TempleEventModel $model)
    {
        $this->model = $model;
    }

    public function getAll(): array
    {
        /** @var Collection<int, TempleEventModel> $models */
        $models = $this->model
            ->with(self::RELATIONS)
            ->newQuery()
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
            $rawSearch = trim((string) $filters['search']);
            $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
            $search = '%'.$escapedSearch.'%';

            $query->where(function ($q) use ($search, $rawSearch) {
                // 1. Direct text columns
                $q->where(function ($idQuery) use ($search): void {
                    $searchId = trim((string) $search, '%');
                    if (is_numeric($searchId)) {
                        $idQuery->where('id', (int) $searchId);
                    }
                })
                    ->orWhere('title', 'like', $search)
                    ->orWhere('slug', 'like', $search)
                    ->orWhere('description', 'like', $search)
                    ->orWhere('content', 'like', $search)
                    ->orWhere('location', 'like', $search)
                    ->orWhere('contact_person', 'like', $search)
                    ->orWhere('contact_phone', 'like', $search)
                    ->orWhere('contact_email', 'like', $search)
                    ->orWhere('start_date', 'like', $search)
                    ->orWhere('end_date', 'like', $search)
                    ->orWhere('created_at', 'like', $search)
                    ->orWhere('updated_at', 'like', $search);

                // 2. Numeric columns (View count, Participants)
                if (is_numeric($rawSearch)) {
                    $q->orWhere('view_count', (int) $rawSearch)
                        ->orWhere('max_participants', (int) $rawSearch)
                        ->orWhere('current_participants', (int) $rawSearch);
                }

                // 3. Category relationship (Mã danh mục, Tên danh mục)
                $q->orWhereHas('category', function ($categoryQuery) use ($search) {
                    $categoryQuery->where(function ($idQuery) use ($search): void {
                        $searchId = trim((string) $search, '%');
                        if (is_numeric($searchId)) {
                            $idQuery->where('id', (int) $searchId);
                        }
                    })
                        ->orWhere('event_category_name', 'like', $search)
                        ->orWhere('slug', 'like', $search);
                });

                // 4. Status (Both raw English and Vietnamese display text)
                $normalized = Str::lower($rawSearch);
                $ascii = Str::ascii($normalized);

                if (str_contains($normalized, 'công khai') || str_contains($ascii, 'cong khai') || str_contains($ascii, 'published') || str_contains($ascii, 'public')) {
                    $q->orWhere('status', 'published');
                } elseif (str_contains($normalized, 'đang diễn ra') || str_contains($ascii, 'dang dien ra') || str_contains($ascii, 'ongoing')) {
                    $q->orWhere('status', 'ongoing');
                } elseif (str_contains($normalized, 'hoàn thành') || str_contains($ascii, 'hoan thanh') || str_contains($ascii, 'completed') || str_contains($ascii, 'done')) {
                    $q->orWhere('status', 'completed');
                } elseif (str_contains($normalized, 'đã hủy') || str_contains($ascii, 'da huy') || str_contains($ascii, 'cancelled') || str_contains($ascii, 'canceled')) {
                    $q->orWhere('status', 'cancelled');
                } elseif (str_contains($normalized, 'lưu nháp') || str_contains($ascii, 'luu nhap') || str_contains($normalized, 'nháp') || str_contains($ascii, 'nhap') || str_contains($ascii, 'draft')) {
                    $q->orWhere('status', 'draft');
                }

                // 5. Event Type (Raw and Vietnamese text)
                if (str_contains($normalized, 'lễ hội') || str_contains($ascii, 'le hoi') || str_contains($ascii, 'festival')) {
                    $q->orWhere('event_type', 'festival');
                } elseif (str_contains($normalized, 'nghi lễ') || str_contains($ascii, 'nghi le') || str_contains($ascii, 'ceremony')) {
                    $q->orWhere('event_type', 'ceremony');
                } elseif (str_contains($normalized, 'thuyết pháp') || str_contains($ascii, 'thuyet phap') || str_contains($ascii, 'teaching')) {
                    $q->orWhere('event_type', 'teaching');
                } elseif (str_contains($normalized, 'khóa tu') || str_contains($ascii, 'khoa tu') || str_contains($ascii, 'retreat')) {
                    $q->orWhere('event_type', 'retreat');
                } elseif (str_contains($normalized, 'hành hương') || str_contains($ascii, 'hanh huong') || str_contains($ascii, 'pilgrimage')) {
                    $q->orWhere('event_type', 'pilgrimage');
                } elseif (str_contains($normalized, 'thiền định') || str_contains($ascii, 'thien dinh') || str_contains($ascii, 'meditation')) {
                    $q->orWhere('event_type', 'meditation');
                } elseif (str_contains($normalized, 'tụng kinh') || str_contains($ascii, 'tung kinh') || str_contains($ascii, 'chanting')) {
                    $q->orWhere('event_type', 'chanting');
                }

                // 6. Creator and Updater relationships
                $q->orWhereHas('creator', function ($creatorQuery) use ($search) {
                    $creatorQuery->where('username', 'like', $search)
                        ->orWhere('email', 'like', $search)
                        ->orWhere('phone', 'like', $search)
                        ->orWhere(function ($idQuery) use ($search): void {
                            $searchId = trim((string) $search, '%');
                            if (is_numeric($searchId)) {
                                $idQuery->where('id', (int) $searchId);
                            }
                        });
                });

                $q->orWhereHas('updater', function ($updaterQuery) use ($search) {
                    $updaterQuery->where('username', 'like', $search)
                        ->orWhere('email', 'like', $search)
                        ->orWhere('phone', 'like', $search)
                        ->orWhere(function ($idQuery) use ($search): void {
                            $searchId = trim((string) $search, '%');
                            if (is_numeric($searchId)) {
                                $idQuery->where('id', (int) $searchId);
                            }
                        });
                });

                // 7. Date format variations (d-m-Y, d-m-Y, d/m, m/Y, d-m-Y H:i)
                try {
                    if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $matches)) {
                        $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                        $year = $matches[3];
                        $time = ! empty($matches[4]) ? ' '.$matches[4] : '';
                        $formattedDate = "{$year}-{$month}-{$day}{$time}";

                        $q->orWhere('start_date', 'like', '%'.$formattedDate.'%')
                            ->orWhere('end_date', 'like', '%'.$formattedDate.'%')
                            ->orWhere('created_at', 'like', '%'.$formattedDate.'%')
                            ->orWhere('updated_at', 'like', '%'.$formattedDate.'%');
                    } elseif (preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $rawSearch, $matches)) {
                        $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                        $formattedDm = "-{$month}-{$day}";

                        $q->orWhere('start_date', 'like', '%'.$formattedDm.'%')
                            ->orWhere('end_date', 'like', '%'.$formattedDm.'%')
                            ->orWhere('created_at', 'like', '%'.$formattedDm.'%')
                            ->orWhere('updated_at', 'like', '%'.$formattedDm.'%');
                    } elseif (preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $rawSearch, $matches)) {
                        $month = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $year = $matches[2];
                        $formattedMy = "{$year}-{$month}";

                        $q->orWhere('start_date', 'like', '%'.$formattedMy.'%')
                            ->orWhere('end_date', 'like', '%'.$formattedMy.'%')
                            ->orWhere('created_at', 'like', '%'.$formattedMy.'%')
                            ->orWhere('updated_at', 'like', '%'.$formattedMy.'%');
                    }
                } catch (\Throwable) {
                }
            });
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = [
            'id', 'id', 'title', 'location', 'event_type', 'start_date', 'end_date', 'status', 'view_count', 'created_by', 'updated_by', 'created_at', 'updated_at',
        ];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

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
            requires_approval: true,
            requires_registration: true,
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
        return $this->model->query()->where('status', '==', 'published')->count();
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
