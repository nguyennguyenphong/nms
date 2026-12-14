<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\Page as PageModel;
use App\Modules\Admin\Application\Contracts\Repositories\PageRepositoryInterface;
use App\Modules\Admin\Domain\Entities\Page as PageEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class PageRepositoryImpl extends BaseRepository implements PageRepositoryInterface
{
    protected PageModel $model;

    public function __construct(PageModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, PageEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, PageModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (PageModel $model): PageEntity => $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(PageEntity $entity): PageEntity
    {
        $model = $this->model->create([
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

    public function findById(int $id): PageEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('Page not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(PageEntity $entity): PageEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();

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

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('Page with identifier not found');
        }

        return true;
    }

    private function mapToEntity(PageModel $model): PageEntity
    {
        return new PageEntity(
            id: $model->id,
            title: $model->title,
            slug: $model->slug,
            content: $model->content,
            meta_title: $model->meta_title,
            meta_description: $model->meta_description,
            is_active: $model->is_active,
            is_system: $model->is_system,
            version: $model->version,
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by
        );
    }
}
