<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\TempleScripture as TempleScriptureModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleScriptureRepositoryInterface;
use App\Modules\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class TempleScriptureRepositoryImpl extends BaseRepository implements TempleScriptureRepositoryInterface
{
    private const RELATIONS = ['category', 'creator', 'updater'];

    public function __construct(
        protected TempleScriptureModel $model,
    ) {}

    /**
     * @return array<int, TempleScriptureEntity>
     */
    public function getAll(): array
    {
        return $this->model->query()
            ->with(self::RELATIONS)
            ->orderByDesc('id')
            ->get()
            ->map(fn (TempleScriptureModel $model): TempleScriptureEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(TempleScriptureEntity $entity): TempleScriptureEntity
    {
        $data = [
            'category_id' => $entity->getCategoryId(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'author' => $entity->getAuthor(),
            'translator' => $entity->getTranslator(),
            'summary' => $entity->getSummary(),
            'content' => $entity->getContent(),
            'pdf_url' => $entity->getPdfUrl(),
            'pdf_file_size' => $entity->getPdfFileSize(),
            'pdf_page_count' => $entity->getPdfPageCount(),
            'epub_url' => $entity->getEpubUrl(),
            'cover_image' => $entity->getCoverImage(),
            'download_count' => $entity->getDownloadCount(),
            'view_count' => $entity->getViewCount(),
            'is_featured' => $entity->getIsFeatured(),
            'is_public' => $entity->getIsPublic(),
            'is_downloaded' => $entity->getIsDownloaded(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ];

        if (! empty($entity->getId())) {
            $data['id'] = $entity->getId();
        }

        $model = $this->model->create($data);
        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): TempleScriptureEntity
    {
        $model = $this->model->query()
            ->with(self::RELATIONS)
            ->where('id', $id)
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleScripture not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleScriptureEntity $entity): TempleScriptureEntity
    {
        $model = $this->model->query()
            ->where('id', $entity->getId())
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleScripture not found with ID: '.$entity->getId());
        }

        $dbVersion = (int) $model->version;
        $expectedVersion = $entity->getVersion();

        if ($expectedVersion !== null && $dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(trans('admin.messages.concurrency'));
        }

        $model->fill([
            'category_id' => $entity->getCategoryId(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'author' => $entity->getAuthor(),
            'translator' => $entity->getTranslator(),
            'summary' => $entity->getSummary(),
            'content' => $entity->getContent(),
            'pdf_url' => $entity->getPdfUrl(),
            'pdf_file_size' => $entity->getPdfFileSize(),
            'pdf_page_count' => $entity->getPdfPageCount(),
            'epub_url' => $entity->getEpubUrl(),
            'cover_image' => $entity->getCoverImage(),
            'is_featured' => $entity->getIsFeatured(),
            'is_public' => $entity->getIsPublic(),
            'is_downloaded' => $entity->getIsDownloaded(),
            'updated_by' => $entity->getUpdatedBy(),
            'version' => $dbVersion + 1,
        ]);
        $model->save();
        $model->loadMissing(self::RELATIONS);

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('TempleScripture with identifier not found: '.$id);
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
            $this->applySearchFilter($query, trim((string) $filters['search']));
        }

        $sortBy = $filters['sort_by'] ?? 'updated_at';
        $sortDir = ($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $allowedSorts = [
            'id',
            'title',
            'slug',
            'author',
            'translator',
            'download_count',
            'view_count',
            'is_featured',
            'is_public',
            'is_downloaded',
            'created_at',
            'updated_at',
        ];

        $query->orderBy(
            in_array($sortBy, $allowedSorts, true) ? $sortBy : 'updated_at',
            $sortDir
        );

        $perPage = $this->resolvePerPage($filters);
        $page = $this->resolvePage($filters);

        return $query->paginate($perPage, ['*'], 'page', $page)
            ->through(fn (TempleScriptureModel $model): TempleScriptureEntity => $this->mapToEntity($model));
    }

    public function getStats(): array
    {
        $row = $this->model->withTrashed()
            ->selectRaw('
                COUNT(CASE WHEN deleted_at IS NULL THEN 1 END) as total,
                COUNT(CASE WHEN deleted_at IS NULL AND is_public = true THEN 1 END) as active,
                COUNT(CASE WHEN deleted_at IS NULL AND is_public = false THEN 1 END) as hidden,
                COUNT(CASE WHEN deleted_at IS NOT NULL THEN 1 END) as deleted,
                COALESCE(SUM(CASE WHEN deleted_at IS NULL THEN download_count ELSE 0 END), 0) as total_downloads,
                COALESCE(SUM(CASE WHEN deleted_at IS NULL THEN view_count ELSE 0 END), 0) as total_views
            ')
            ->first();

        return [
            'total' => (int) ($row?->total ?? 0),
            'active' => (int) ($row?->active ?? 0),
            'hidden' => (int) ($row?->hidden ?? 0),
            'deleted' => (int) ($row?->deleted ?? 0),
            'totalDownloads' => (int) ($row?->total_downloads ?? 0),
            'totalViews' => (int) ($row?->total_views ?? 0),
        ];
    }

    public function getTotalScriptures(): int
    {
        return $this->model->query()->count('*');
    }

    public function getTotalDeletedData(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getTotalHiddenData(): int
    {
        return $this->model->query()->where('is_public', false)->count('*');
    }

    public function getTotalDownloads(): int
    {
        return (int) ($this->model->query()->sum('download_count') ?? 0);
    }

    public function getTotalViews(): int
    {
        return (int) ($this->model->query()->sum('view_count') ?? 0);
    }

    private function applySearchFilter(Builder $query, string $rawSearch): void
    {
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], Str::lower($rawSearch));
        $search = '%'.$escapedSearch.'%';

        $query->where(function (Builder $q) use ($search, $rawSearch): void {
            if (is_numeric($rawSearch)) {
                $q->where('id', (int) $rawSearch);
            } else {
                $q->whereRaw('1 = 0');
            }

            $q->orWhereRaw('LOWER(title) LIKE ?', [$search])
                ->orWhereRaw("LOWER(COALESCE(slug, '')) LIKE ?", [$search])
                ->orWhereRaw("LOWER(COALESCE(author, '')) LIKE ?", [$search])
                ->orWhereRaw("LOWER(COALESCE(translator, '')) LIKE ?", [$search])
                ->orWhereRaw("LOWER(COALESCE(summary, '')) LIKE ?", [$search]);

            $this->applyPublicStatusSearch($q, $rawSearch);
            $q->orWhereHas('category', fn (Builder $relQuery) => $relQuery->whereRaw('LOWER(scripture_category_name) LIKE ?', [$search]));
            $this->applyDateSearch($q, $rawSearch);
        });
    }

    private function applyPublicStatusSearch(Builder $query, string $rawSearch): void
    {
        $normalized = Str::lower($rawSearch);
        $ascii = Str::ascii($normalized);

        if (str_contains($normalized, 'công khai') || str_contains($ascii, 'cong khai') || str_contains($ascii, 'public') || str_contains($ascii, 'active')) {
            $query->orWhere('is_public', true);

            return;
        }

        if (str_contains($normalized, 'ẩn') || $ascii === 'an' || str_contains($ascii, 'hidden') || str_contains($ascii, 'private')) {
            $query->orWhere('is_public', false);
        }
    }

    private function applyDateSearch(Builder $query, string $rawSearch): void
    {
        $formatted = match (true) {
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $matches) => sprintf('%s-%02d-%02d%s', $matches[3], (int) $matches[2], (int) $matches[1], ! empty($matches[4]) ? ' '.$matches[4] : ''),
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $rawSearch, $matches) => sprintf('-%02d-%02d', (int) $matches[2], (int) $matches[1]),
            (bool) preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $rawSearch, $matches) => sprintf('%s-%02d', $matches[2], (int) $matches[1]),
            default => null,
        };

        if ($formatted !== null) {
            $pattern = '%'.$formatted.'%';
            $query->orWhereRaw('CAST(created_at AS TEXT) LIKE ?', [$pattern])
                ->orWhereRaw('CAST(updated_at AS TEXT) LIKE ?', [$pattern]);
        }
    }

    private function mapToEntity(TempleScriptureModel $model): TempleScriptureEntity
    {
        return new TempleScriptureEntity(
            id: $model->id,
            category_id: $model->category_id,
            title: $model->title,
            slug: $model->slug,
            author: $model->author,
            translator: $model->translator,
            summary: $model->summary,
            content: $model->content,
            pdf_url: $model->pdf_url,
            pdf_file_size: $model->pdf_file_size,
            pdf_page_count: $model->pdf_page_count,
            epub_url: $model->epub_url,
            cover_image: $model->cover_image,
            download_count: $model->download_count,
            view_count: $model->view_count,
            is_featured: (bool) $model->is_featured,
            is_public: (bool) $model->is_public,
            is_downloaded: (bool) $model->is_downloaded,
            version: (int) ($model->version ?? 1),
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by,
            created_name: $model->creator?->username ?? $model->creator?->name,
            updated_name: $model->updater?->username ?? $model->updater?->name,
            category_name: $model->category?->scripture_category_name,
        );
    }
}
