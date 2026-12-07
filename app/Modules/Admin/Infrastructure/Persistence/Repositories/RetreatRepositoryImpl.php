<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleRetreat as TempleRetreatModel;
use App\Modules\Admin\Application\Contracts\Repositories\RetreatRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Retreat as RetreatEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

/**
 * Repository implementation for managing Retreats.
 */
class RetreatRepositoryImpl implements RetreatRepositoryInterface
{
    private const RELATIONS = ['category', 'creator', 'updater'];

    protected TempleRetreatModel $model;

    public function __construct(TempleRetreatModel $model)
    {
        $this->model = $model;
    }

    /** @return RetreatEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, TempleRetreatModel> $models */
        $models = $this->model
            ->newQuery()
            ->with(self::RELATIONS)
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (TempleRetreatModel $model): RetreatEntity => $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(RetreatEntity $entity): RetreatEntity
    {
        $attributes = [
            'retreat_category_id' => $entity->getRetreatCategoryId(),
            'retreat_name' => $entity->getRetreatName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'content' => $entity->getContent(),
            'start_time' => $entity->getStartTime()?->toDateTimeString(),
            'end_time' => $entity->getEndTime()?->toDateTimeString(),
            'max_participants' => $entity->getMaxParticipants(),
            'current_participants' => $entity->getCurrentParticipants() ?? 0,
            'fee_amount' => $entity->getFeeAmount() ?? 0,
            'status' => $entity->getStatus() ?? 'draft',
            'version' => 1,
            'thumbnail' => $entity->getThumbnail(),
            'banner' => $entity->getBanner(),
            'avatar' => $entity->getAvatar(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ];

        if (! empty($entity->getId())) {
            $attributes['id'] = $entity->getId();
        }

        $model = $this->model->create($attributes);

        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): RetreatEntity
    {
        $model = $this->model->query()->with(self::RELATIONS)->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('Retreat not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(RetreatEntity $entity): RetreatEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->first();
        if ($model === null) {
            throw new NotFoundException('Retreat with identifier not found: '.$entity->getId());
        }

        $expectedVersion = $entity->getVersion();
        $dbVersion = (int) ($model->version ?? 1);
        if ($expectedVersion !== null && $dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Data has been updated by another session. Please reload and try again.'
            );
        }

        $model->fill([
            'retreat_category_id' => $entity->getRetreatCategoryId(),
            'retreat_name' => $entity->getRetreatName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'content' => $entity->getContent(),
            'start_time' => $entity->getStartTime()?->toDateTimeString(),
            'end_time' => $entity->getEndTime()?->toDateTimeString(),
            'max_participants' => $entity->getMaxParticipants(),
            'current_participants' => $entity->getCurrentParticipants(),
            'fee_amount' => $entity->getFeeAmount(),
            'status' => $entity->getStatus(),
            'version' => $dbVersion + 1,
            'thumbnail' => $entity->getThumbnail(),
            'banner' => $entity->getBanner(),
            'avatar' => $entity->getAvatar(),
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
            throw new NotFoundException('Retreat with identifier not found: '.$id);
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
                    ->orWhere('retreat_name', 'like', $search)
                    ->orWhere('slug', 'like', $search)
                    ->orWhere('description', 'like', $search)
                    ->orWhere('content', 'like', $search);

                // 2. Numeric columns
                if (is_numeric($rawSearch)) {
                    $num = is_float($rawSearch + 0) ? (float) $rawSearch : (int) $rawSearch;
                    $q->orWhere('fee_amount', $num)
                        ->orWhere('max_participants', (int) $rawSearch)
                        ->orWhere('current_participants', (int) $rawSearch);
                }

                // 3. Category relationship
                $q->orWhereHas('category', function ($catQuery) use ($search) {
                    $catQuery->where('retreat_category_name', 'like', $search)
                        ->orWhere(function ($idQuery) use ($search): void {
                            $searchId = trim((string) $search, '%');
                            if (is_numeric($searchId)) {
                                $idQuery->where('id', (int) $searchId);
                            }
                        })
                        ->orWhere('slug', 'like', $search);
                });

                // 4. Status mapping (Vietnamese & English)
                $normalized = Str::lower($rawSearch);
                $ascii = Str::ascii($normalized);

                if (str_contains($normalized, 'công khai') || str_contains($ascii, 'cong khai') || str_contains($ascii, 'active') || str_contains($ascii, 'published')) {
                    $q->orWhere('status', 'published')->orWhere('status', 'active');
                } elseif (str_contains($normalized, 'lưu nháp') || str_contains($ascii, 'nhap') || str_contains($ascii, 'draft')) {
                    $q->orWhere('status', 'draft');
                } elseif (str_contains($normalized, 'đang diễn ra') || str_contains($ascii, 'dien ra') || str_contains($ascii, 'ongoing')) {
                    $q->orWhere('status', 'ongoing');
                } elseif (str_contains($normalized, 'hoàn thành') || str_contains($ascii, 'hoan thanh') || str_contains($ascii, 'completed')) {
                    $q->orWhere('status', 'completed');
                } elseif (str_contains($normalized, 'đã hủy') || str_contains($ascii, 'da huy') || str_contains($ascii, 'cancelled')) {
                    $q->orWhere('status', 'cancelled');
                }

                // 5. Audit relationships (creator & updater)
                $q->orWhereHas('creator', function ($creatorQuery) use ($search) {
                    $creatorQuery->where('name', 'like', $search)
                        ->orWhere('username', 'like', $search)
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
                    $updaterQuery->where('name', 'like', $search)
                        ->orWhere('username', 'like', $search)
                        ->orWhere('email', 'like', $search)
                        ->orWhere('phone', 'like', $search)
                        ->orWhere(function ($idQuery) use ($search): void {
                            $searchId = trim((string) $search, '%');
                            if (is_numeric($searchId)) {
                                $idQuery->where('id', (int) $searchId);
                            }
                        });
                });

                // 6. Date format variations (d-m-Y, d-m-Y, d/m, m/Y, d-m-Y H:i)
                try {
                    if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $matches)) {
                        $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                        $year = $matches[3];
                        $time = ! empty($matches[4]) ? ' '.$matches[4] : '';
                        $formattedDate = "{$year}-{$month}-{$day}{$time}";

                        $q->orWhere('start_time', 'like', '%'.$formattedDate.'%')
                            ->orWhere('end_time', 'like', '%'.$formattedDate.'%')
                            ->orWhere('created_at', 'like', '%'.$formattedDate.'%')
                            ->orWhere('updated_at', 'like', '%'.$formattedDate.'%');
                    } elseif (preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $rawSearch, $matches)) {
                        $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                        $formattedDm = "-{$month}-{$day}";

                        $q->orWhere('start_time', 'like', '%'.$formattedDm.'%')
                            ->orWhere('end_time', 'like', '%'.$formattedDm.'%')
                            ->orWhere('created_at', 'like', '%'.$formattedDm.'%')
                            ->orWhere('updated_at', 'like', '%'.$formattedDm.'%');
                    } elseif (preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $rawSearch, $matches)) {
                        $month = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $year = $matches[2];
                        $formattedMy = "{$year}-{$month}";

                        $q->orWhere('start_time', 'like', '%'.$formattedMy.'%')
                            ->orWhere('end_time', 'like', '%'.$formattedMy.'%')
                            ->orWhere('created_at', 'like', '%'.$formattedMy.'%')
                            ->orWhere('updated_at', 'like', '%'.$formattedMy.'%');
                    }
                } catch (\Throwable) {
                }
            });
        }

        if (! empty($filters['retreat_category_id'])) {
            $query->where('retreat_category_id', $filters['retreat_category_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = [
            'id', 'retreat_name', 'slug', 'start_time', 'end_time', 'max_participants', 'fee_amount', 'status', 'created_at', 'updated_at', 'created_by', 'updated_by',
        ];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);
        $page = (int) ($filters['page'] ?? 1);

        return $query->paginate($perPage, ['*'], 'page', $page > 0 ? $page : 1)
            ->through(fn (TempleRetreatModel $m) => $this->mapToEntity($m));
    }

    public function getTotalRetreats(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalDeletedRetreats(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getTotalHiddenRetreats(): int
    {
        return $this->model->query()->where('status', 'draft')->count();
    }

    public function getTotalOngoingRetreats(): int
    {
        $now = now();

        return $this->model->query()
            ->where('start_time', '<=', $now)
            ->where('end_time', '>=', $now)
            ->count();
    }

    public function getStats(): array
    {
        $now = now()->toDateTimeString();

        $row = $this->model->query()
            ->withTrashed()
            ->selectRaw('
                COUNT(CASE WHEN deleted_at IS NULL THEN 1 END) as total,
                COUNT(CASE WHEN deleted_at IS NULL AND status = \'published\' THEN 1 END) as active,
                COUNT(CASE WHEN deleted_at IS NULL AND status = \'draft\' THEN 1 END) as hidden,
                COUNT(CASE WHEN deleted_at IS NOT NULL THEN 1 END) as deleted,
                COUNT(CASE WHEN deleted_at IS NULL AND start_time <= ? AND end_time >= ? THEN 1 END) as ongoing
            ', [$now, $now])
            ->first();

        return [
            'total' => (int) ($row->total ?? 0),
            'active' => (int) ($row->active ?? 0),
            'hidden' => (int) ($row->hidden ?? 0),
            'deleted' => (int) ($row->deleted ?? 0),
            'ongoing' => (int) ($row->ongoing ?? 0),
        ];
    }

    private function mapToEntity(TempleRetreatModel $m): RetreatEntity
    {
        return new RetreatEntity(
            id: $m->id,
            retreat_category_id: $m->retreat_category_id,
            retreat_name: $m->retreat_name,
            slug: $m->slug,
            description: $m->description,
            content: $m->content,
            start_time: $m->start_time ? Carbon::parse($m->start_time) : null,
            end_time: $m->end_time ? Carbon::parse($m->end_time) : null,
            max_participants: $m->max_participants,
            current_participants: $m->current_participants,
            fee_amount: (float) $m->fee_amount,
            status: $m->status,
            thumbnail: $m->thumbnail,
            banner: $m->banner,
            avatar: $m->avatar,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->username ?? $m->creator?->id ?? '-',
            updated_name: $m->updater?->username ?? $m->updater?->id ?? '-',
            version: $m->version ?? 1,
            category_name: $m->category?->retreat_category_name,
        );
    }
}
