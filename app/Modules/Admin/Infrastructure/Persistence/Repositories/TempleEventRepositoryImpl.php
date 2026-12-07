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
            $this->applySearchFilter($query, (string) $filters['search']);
        }

        $this->applySorting($query, $filters);

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate($perPage)
            ->through(fn (TempleEventModel $m) => $this->mapToEntity($m));
    }

    private function applySearchFilter($query, string $rawSearchInput): void
    {
        $rawSearch = trim($rawSearchInput);
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
        $search = '%'.$escapedSearch.'%';

        $query->where(function ($q) use ($search, $rawSearch): void {
            $this->applyDirectAndNumericConditions($q, $search, $rawSearch);
            $this->applyRelationConditions($q, $search);
            $this->applyEnumTextConditions($q, $rawSearch);
            $this->applyDateConditions($q, $rawSearch);
        });
    }

    private function applyDirectAndNumericConditions($q, string $search, string $rawSearch): void
    {
        $this->applyIdCondition($q, $rawSearch);

        $q->orWhereLike('title', $search, caseSensitive: false)
            ->orWhereLike('slug', $search, caseSensitive: false)
            ->orWhereLike('description', $search, caseSensitive: false)
            ->orWhereLike('content', $search, caseSensitive: false)
            ->orWhereLike('location', $search, caseSensitive: false)
            ->orWhereLike('contact_person', $search, caseSensitive: false)
            ->orWhereLike('contact_phone', $search, caseSensitive: false)
            ->orWhereLike('contact_email', $search, caseSensitive: false)
            ->orWhereLike('start_date', $search, caseSensitive: false)
            ->orWhereLike('end_date', $search, caseSensitive: false)
            ->orWhereLike('created_at', $search, caseSensitive: false)
            ->orWhereLike('updated_at', $search, caseSensitive: false);

        if (is_numeric($rawSearch)) {
            $numericValue = (int) $rawSearch;
            $q->orWhere('view_count', $numericValue)
                ->orWhere('max_participants', $numericValue)
                ->orWhere('current_participants', $numericValue);
        }
    }

    private function applyRelationConditions($q, string $search): void
    {
        $q->orWhereHas('category', function ($categoryQuery) use ($search): void {
            $categoryQuery->where(function ($subQuery) use ($search): void {
                $subQuery->whereLike('event_category_name', $search, caseSensitive: false)
                    ->orWhereLike('slug', $search, caseSensitive: false);
                $this->applyIdCondition($subQuery, trim($search, '%'), true);
            });
        });

        foreach (['creator', 'updater'] as $relation) {
            $q->orWhereHas($relation, function ($userQuery) use ($search): void {
                $userQuery->where(function ($subQuery) use ($search): void {
                    $subQuery->whereLike('username', $search, caseSensitive: false)
                        ->orWhereLike('email', $search, caseSensitive: false)
                        ->orWhereLike('phone', $search, caseSensitive: false);
                    $this->applyIdCondition($subQuery, trim($search, '%'), true);
                });
            });
        }
    }

    private function applyEnumTextConditions($q, string $rawSearch): void
    {
        $normalized = Str::lower($rawSearch);
        $ascii = Str::ascii($normalized);

        $matchedStatus = $this->resolveStatusFromKeyword($normalized, $ascii);
        if ($matchedStatus !== null) {
            $q->orWhere('status', $matchedStatus);
        }

        $matchedEventType = $this->resolveEventTypeFromKeyword($normalized, $ascii);
        if ($matchedEventType !== null) {
            $q->orWhere('event_type', $matchedEventType);
        }
    }

    private function resolveStatusFromKeyword(string $normalized, string $ascii): ?string
    {
        $statusKeywords = [
            'published' => ['công khai', 'cong khai', 'published', 'public'],
            'ongoing' => ['đang diễn ra', 'dang dien ra', 'ongoing'],
            'completed' => ['hoàn thành', 'hoan thanh', 'completed', 'done'],
            'cancelled' => ['đã hủy', 'da huy', 'cancelled', 'canceled'],
            'draft' => ['lưu nháp', 'luu nhap', 'nháp', 'nhap', 'draft'],
        ];

        return $this->matchKeywordGroup($statusKeywords, $normalized, $ascii);
    }

    private function resolveEventTypeFromKeyword(string $normalized, string $ascii): ?string
    {
        $eventTypeKeywords = [
            'festival' => ['lễ hội', 'le hoi', 'festival'],
            'ceremony' => ['nghi lễ', 'nghi le', 'ceremony'],
            'teaching' => ['thuyết pháp', 'thuyet phap', 'teaching'],
            'retreat' => ['khóa tu', 'khoa tu', 'retreat'],
            'pilgrimage' => ['hành hương', 'hanh huong', 'pilgrimage'],
            'meditation' => ['thiền định', 'thien dinh', 'meditation'],
            'chanting' => ['tụng kinh', 'tung kinh', 'chanting'],
        ];

        return $this->matchKeywordGroup($eventTypeKeywords, $normalized, $ascii);
    }

    /**
     * @param  array<string, list<string>>  $groups
     */
    private function matchKeywordGroup(array $groups, string $normalized, string $ascii): ?string
    {
        foreach ($groups as $value => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($normalized, $keyword) || str_contains($ascii, $keyword)) {
                    return $value;
                }
            }
        }

        return null;
    }

    private function applyDateConditions($q, string $rawSearch): void
    {
        $datePattern = $this->extractFormattedDatePattern($rawSearch);
        if ($datePattern === null) {
            return;
        }

        $likePattern = '%'.$datePattern.'%';
        $q->orWhere('start_date', 'like', $likePattern)
            ->orWhere('end_date', 'like', $likePattern)
            ->orWhere('created_at', 'like', $likePattern)
            ->orWhere('updated_at', 'like', $likePattern);
    }

    private function extractFormattedDatePattern(string $rawSearch): ?string
    {
        $pattern = null;

        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $matches)) {
            $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
            $time = ! empty($matches[4]) ? ' '.$matches[4] : '';
            $pattern = "{$matches[3]}-{$month}-{$day}{$time}";
        } elseif (preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $rawSearch, $matches)) {
            $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
            $pattern = "-{$month}-{$day}";
        } elseif (preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $rawSearch, $matches)) {
            $month = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $pattern = "{$matches[2]}-{$month}";
        }

        return $pattern;
    }

    private function applyIdCondition($query, string $candidate, bool $useOr = false): void
    {
        if (is_numeric($candidate)) {
            if ($useOr) {
                $query->orWhere('id', (int) $candidate);
            } else {
                $query->where('id', (int) $candidate);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function applySorting($query, array $filters): void
    {
        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = ($filters['sort_dir'] ?? 'desc') === 'desc' ? 'desc' : 'asc';

        $allowedSorts = [
            'id', 'title', 'location', 'event_type', 'start_date', 'end_date',
            'status', 'view_count', 'created_by', 'updated_by', 'created_at', 'updated_at',
        ];

        $column = in_array($sortBy, $allowedSorts, true) ? $sortBy : 'id';
        $query->orderBy($column, $sortDir);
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
