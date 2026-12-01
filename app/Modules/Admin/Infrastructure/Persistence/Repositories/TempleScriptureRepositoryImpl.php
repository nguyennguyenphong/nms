<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Application\Contracts\Repositories\TempleScriptureRepositoryInterface;
use App\Models\TempleScripture as TempleScriptureModel;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TempleScriptureRepositoryImpl implements TempleScriptureRepositoryInterface
{
    protected TempleScriptureModel $model;

    public function __construct(TempleScriptureModel $model)
    {
        $this->model = $model;
    }

    public function getAll(): array
    {
        return $this->model->query()
            ->with(['category', 'creator', 'updater'])
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (TempleScriptureModel $m) => $this->mapToEntity($m))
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
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ];

        if (! empty($entity->getCode())) {
            $data['code'] = $entity->getCode();
        }

        $model = $this->model->create($data);

        return $this->mapToEntity($model->load(['category', 'creator', 'updater']));
    }

    public function findByCode(string $code): TempleScriptureEntity
    {
        $model = $this->model->query()
            ->with(['category', 'creator', 'updater'])
            ->where('code', $code)
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleScripture not found by code: '.$code);
        }

        return $this->mapToEntity($model);
    }

    public function update(TempleScriptureEntity $entity): TempleScriptureEntity
    {
        $model = $this->model->query()
            ->where('code', $entity->getCode())
            ->first();

        if ($model === null) {
            throw new NotFoundException('TempleScripture not found by code: '.$entity->getCode());
        }

        $dbVersion = (int) $model->version;
        $expectedVersion = $entity->getVersion();

        if ($expectedVersion !== null && $dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(
                'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
            );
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
            'updated_by' => $entity->getUpdatedBy(),
            'version' => $dbVersion + 1,
        ]);
        $model->save();
        $model->loadMissing(['category', 'creator', 'updater']);

        return $this->mapToEntity($model);
    }

    public function delete(string $code): bool
    {
        $model = $this->model->query()->where('code', $code)->first();
        if ($model === null) {
            throw new NotFoundException('TempleScripture with identifier not found: '.$code);
        }

        return (bool) $model->delete();
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['category', 'creator', 'updater']);

        if (! empty($filters['search'])) {
            $search = '%'.$filters['search'].'%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                    ->orWhere('author', 'like', $search)
                    ->orWhere('translator', 'like', $search);
            });
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = ['id', 'title', 'author', 'download_count', 'view_count', 'is_featured', 'is_public', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = $filters['per_page'] ?? 10;

        return $query->paginate($perPage)
            ->through(fn (TempleScriptureModel $m) => $this->mapToEntity($m));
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
        return $this->model->query()->where('is_public', 0)->count('*');
    }

    public function getTotalDownloads(): int
    {
        return (int) ($this->model->query()->sum('download_count') ?? 0);
    }

    public function getTotalViews(): int
    {
        return (int) ($this->model->query()->sum('view_count') ?? 0);
    }

    private function mapToEntity(TempleScriptureModel $m): TempleScriptureEntity
    {
        return new TempleScriptureEntity(
            id: $m->id,
            code: $m->code,
            category_id: $m->category_id,
            title: $m->title,
            slug: $m->slug,
            author: $m->author,
            translator: $m->translator,
            summary: $m->summary,
            content: $m->content,
            pdf_url: $m->pdf_url,
            pdf_file_size: $m->pdf_file_size,
            pdf_page_count: $m->pdf_page_count,
            epub_url: $m->epub_url,
            cover_image: $m->cover_image,
            download_count: $m->download_count,
            view_count: $m->view_count,
            is_featured: $m->is_featured ? 1 : 0,
            is_public: $m->is_public ? 1 : 0,
            version: (int) ($m->version ?? 1),
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->username ?? $m->creator?->name,
            updated_name: $m->updater?->username ?? $m->updater?->name,
            category_name: $m->category?->scripture_category_name,
            category_code: $m->category?->code,
            created_code: $m->creator?->code ?? null,
            updated_code: $m->updater?->code ?? null
        );
    }
}
