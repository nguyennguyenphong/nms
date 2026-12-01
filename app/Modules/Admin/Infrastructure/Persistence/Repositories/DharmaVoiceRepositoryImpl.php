<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\DharmaVoice as DharmaVoiceModel;
use App\Modules\Admin\Application\Contracts\Repositories\DharmaVoiceRepositoryInterface;
use App\Modules\Admin\Domain\Entities\DharmaVoice as DharmaVoiceEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Collection;

class DharmaVoiceRepositoryImpl implements DharmaVoiceRepositoryInterface
{
    private const RELATIONS = ['category', 'monastic', 'creator', 'updater'];

    protected DharmaVoiceModel $model;

    public function __construct(DharmaVoiceModel $model)
    {
        $this->model = $model;
    }

    public function getAll(): array
    {
        /** @var Collection<int, DharmaVoiceModel> $models */
        $models = $this->model->query()
            ->with(self::RELATIONS)
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (DharmaVoiceModel $model): DharmaVoiceEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(DharmaVoiceEntity $entity): DharmaVoiceEntity
    {
        $attributes = [
            'category_id' => $entity->getCategoryId(),
            'monastic_id' => $entity->getMonasticId(),
            'monastic_name' => $entity->getMonasticName(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'content' => $entity->getContent(),
            'type' => $entity->getType(),
            'media_url' => $entity->getMediaUrl(),
            'duration' => $entity->getDuration(),
            'view_count' => $entity->getViewCount() ?? 0,
            'is_featured' => $entity->getIsFeatured(),
            'status' => $entity->getStatus(),
            'thumbnail' => $entity->getThumbnail(),
            'version' => 1,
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

    public function findById(int $id): DharmaVoiceEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('DharmaVoice not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(DharmaVoiceEntity $entity): DharmaVoiceEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->first();
        if ($model === null) {
            throw new NotFoundException('DharmaVoice with identifier not found: '.$entity->getId());
        }

        $expectedVersion = $entity->getVersion();
        $dbVersion = (int) ($model->version ?? 1);
        if ($expectedVersion !== null && $dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Data has been updated by another session. Please reload and try again.'
            );
        }

        $model->fill([
            'category_id' => $entity->getCategoryId(),
            'monastic_id' => $entity->getMonasticId(),
            'monastic_name' => $entity->getMonasticName(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'content' => $entity->getContent(),
            'type' => $entity->getType(),
            'media_url' => $entity->getMediaUrl(),
            'duration' => $entity->getDuration(),
            'is_featured' => $entity->getIsFeatured(),
            'status' => $entity->getStatus(),
            'thumbnail' => $entity->getThumbnail(),
            'version' => $dbVersion + 1,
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
            throw new NotFoundException('DharmaVoice with identifier not found: '.$id);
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
                    ->orWhere('media_url', 'like', $search);

                // 2. Numeric columns
                if (is_numeric($rawSearch)) {
                    $q->orWhere('view_count', (int) $rawSearch)
                        ->orWhere('duration', (int) $rawSearch);
                }

                // 3. Category relationship
                $q->orWhereHas('category', function ($catQuery) use ($search) {
                    $catQuery->where('dharma_category_name', 'like', $search)
                        ->orWhere(function ($idQuery) use ($search): void {
                            $searchId = trim((string) $search, '%');
                            if (is_numeric($searchId)) {
                                $idQuery->where('id', (int) $searchId);
                            }
                        })
                        ->orWhere('slug', 'like', $search);
                });

                // 4. Monastic relationship
                $q->orWhereHas('monastic', function ($monasticQuery) use ($search) {
                    $monasticQuery->where('name', 'like', $search)
                        ->orWhere('buddhist_name', 'like', $search)
                        ->orWhere(function ($idQuery) use ($search): void {
                            $searchId = trim((string) $search, '%');
                            if (is_numeric($searchId)) {
                                $idQuery->where('id', (int) $searchId);
                            }
                        });
                });

                // 5. Status mapping
                $normalized = Str::lower($rawSearch);
                $ascii = Str::ascii($normalized);

                if (str_contains($normalized, 'công bố') || str_contains($ascii, 'cong bo') || str_contains($ascii, 'published') || str_contains($ascii, 'phát hành')) {
                    $q->orWhere('status', 'published');
                } elseif (str_contains($normalized, 'nháp') || str_contains($ascii, 'nhap') || str_contains($ascii, 'draft')) {
                    $q->orWhere('status', 'draft');
                } elseif (str_contains($normalized, 'lưu trữ') || str_contains($ascii, 'luu tru') || str_contains($ascii, 'archived')) {
                    $q->orWhere('status', 'archived');
                }

                // 6. Type mapping
                if (str_contains($normalized, 'video') || str_contains($ascii, 'youtube')) {
                    $q->orWhere('type', 'video');
                } elseif (str_contains($normalized, 'audio') || str_contains($ascii, 'am thanh') || str_contains($ascii, 'mp3')) {
                    $q->orWhere('type', 'audio');
                } elseif (str_contains($normalized, 'văn bản') || str_contains($ascii, 'van ban') || str_contains($ascii, 'text')) {
                    $q->orWhere('type', 'text');
                }

                // 7. Featured mapping
                if (str_contains($normalized, 'nổi bật') || str_contains($ascii, 'noi bat') || str_contains($ascii, 'featured')) {
                    $q->orWhere('is_featured', 1);
                }

                // 8. Creator & Updater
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

                // 9. Dates
                try {
                    if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $matches)) {
                        $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                        $year = $matches[3];
                        $time = ! empty($matches[4]) ? ' '.$matches[4] : '';
                        $formattedDate = "{$year}-{$month}-{$day}{$time}";

                        $q->orWhere('created_at', 'like', '%'.$formattedDate.'%')
                            ->orWhere('updated_at', 'like', '%'.$formattedDate.'%');
                    } elseif (preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $rawSearch, $matches)) {
                        $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                        $formattedDm = "-{$month}-{$day}";

                        $q->orWhere('created_at', 'like', '%'.$formattedDm.'%')
                            ->orWhere('updated_at', 'like', '%'.$formattedDm.'%');
                    } elseif (preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $rawSearch, $matches)) {
                        $month = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $year = $matches[2];
                        $formattedMy = "{$year}-{$month}";

                        $q->orWhere('created_at', 'like', '%'.$formattedMy.'%')
                            ->orWhere('updated_at', 'like', '%'.$formattedMy.'%');
                    }
                } catch (\Throwable) {
                }
            });
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = ['id', 'id', 'title', 'type', 'view_count', 'is_featured', 'status', 'created_at', 'updated_at', 'created_by', 'updated_by'];
        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = (int) ($filters['per_page'] ?? 10);
        $page = (int) ($filters['page'] ?? 1);

        return $query->paginate($perPage, ['*'], 'page', $page > 0 ? $page : 1)
            ->through(fn (DharmaVoiceModel $m) => $this->mapToEntity($m));
    }

    public function getTotalVoices(): int
    {
        return $this->model->query()->count();
    }

    public function getTotalDeletedData(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getTotalHiddenData(): int
    {
        return $this->model->query()->where('status', 'draft')->count();
    }

    private function mapToEntity(DharmaVoiceModel $m): DharmaVoiceEntity
    {
        return new DharmaVoiceEntity(
            id: $m->id,
            category_id: $m->category_id,
            monastic_id: $m->monastic_id,
            title: $m->title,
            slug: $m->slug,
            description: $m->description,
            content: $m->content,
            type: $m->type,
            media_url: $m->media_url,
            duration: $m->duration,
            view_count: $m->view_count,
            is_featured: $m->is_featured ? 1 : 0,
            status: $m->status,
            thumbnail: $m->thumbnail,
            version: $m->version ?? 1,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->username ?? $m->creator?->id ?? '-',
            updated_name: $m->updater?->username ?? $m->updater?->id ?? '-',
            category_name: $m->category?->dharma_category_name,
            monastic_name: $m->monastic_name ?: ($m->monastic?->dharma_name ?? $m->monastic?->full_name)
        );
    }
}
