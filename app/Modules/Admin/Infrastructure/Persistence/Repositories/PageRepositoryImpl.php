<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Page as PageModel;
use App\Modules\Admin\Application\Contracts\Repositories\PageRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Page as PageEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;

class PageRepositoryImpl implements PageRepositoryInterface
{
    protected PageModel $model;

    public function __construct(PageModel $model)
    {
        $this->model = $model;
    }

    /** @return PageEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (PageModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function create(PageEntity $entity): PageEntity
    {
        $model = $this->model->create([
            'code' => $entity->getCode(),
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'content' => $entity->getContent(),
            'meta_title' => $entity->getMetaTitle(),
            'meta_description' => $entity->getMetaDescription(),
            'is_active' => $entity->getIsActive(),
            'is_system' => $entity->getIsSystem(),
            'version' => $entity->getVersion() ?? 'LK 0.0.0',
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findByCode(string $code): PageEntity
    {
        $model = $this->model->query()->where('code', $code)->first();
        if ($model === null) {
            throw new NotFoundException('Page not found by code: '.$code);
        }

        return $this->mapToEntity($model);
    }

    public function update(PageEntity $entity): PageEntity
    {
        $model = $this->model->query()->where('code', $entity->getCode())->firstOrFail();

        // Version auto-increment logic
        $currentVersion = $model->version ?? 'LK 0.0.0';
        $newVersion = 'LK 0.0.0';
        if (preg_match('/^LK\s*(\d+)\.(\d+)\.(\d+)$/i', $currentVersion, $matches)) {
            $x = (int) $matches[1];
            $y = (int) $matches[2];
            $z = (int) $matches[3] + 1;
            $newVersion = "LK $x.$y.$z";
        } else {
            $newVersion = 'LK 0.0.1';
        }

        $model->fill([
            'title' => $entity->getTitle(),
            'slug' => $entity->getSlug(),
            'content' => $entity->getContent(),
            'meta_title' => $entity->getMetaTitle(),
            'meta_description' => $entity->getMetaDescription(),
            'is_active' => $entity->getIsActive(),
            'is_system' => $entity->getIsSystem(),
            'version' => $newVersion,
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(string $code): bool
    {
        $affectedRows = $this->model->query()->where('code', $code)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('Page with identifier not found');
        }

        return true;
    }

    private function mapToEntity(PageModel $m): PageEntity
    {
        return new PageEntity(
            id: $m->id,
            code: $m->code,
            title: $m->title,
            slug: $m->slug,
            content: $m->content,
            meta_title: $m->meta_title,
            meta_description: $m->meta_description,
            is_active: $m->is_active,
            is_system: $m->is_system,
            version: $m->version,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
