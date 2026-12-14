<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\ExportTemplate as ExportTemplateModel;
use App\Modules\Admin\Application\Contracts\Repositories\ExportTemplateRepositoryInterface;
use App\Modules\Admin\Domain\Entities\ExportTemplate as ExportTemplateEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ExportTemplateRepositoryImpl extends BaseRepository implements ExportTemplateRepositoryInterface
{
    protected ExportTemplateModel $model;

    public function __construct(ExportTemplateModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, ExportTemplateEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, ExportTemplateModel> $models */
        $models = $this->model->query()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (ExportTemplateModel $model): ExportTemplateEntity => $this->mapToEntity($model))
            ->all();
    }

    public function create(ExportTemplateEntity $entity): ExportTemplateEntity
    {
        $model = $this->model->create([
            'model_id' => $entity->getModelId(),
            'name' => $entity->getName(),
            'slug' => $entity->getSlug(),
            'type' => $entity->getType(),
            'description' => $entity->getDescription(),
            'html_content' => $entity->getHtmlContent(),
            'css_content' => $entity->getCssContent(),
            'variables' => $entity->getVariables(),
            'orientation' => $entity->getOrientation(),
            'paper_size' => $entity->getPaperSize(),
            'is_active' => $entity->getIsActive(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model->load('model'));
    }

    public function findById(int $id): ExportTemplateEntity
    {
        $model = $this->model->query()->with(['model', 'creator', 'updater'])->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('ExportTemplate not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(ExportTemplateEntity $entity): ExportTemplateEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'model_id' => $entity->getModelId(),
            'name' => $entity->getName(),
            'slug' => $entity->getSlug(),
            'type' => $entity->getType(),
            'description' => $entity->getDescription(),
            'html_content' => $entity->getHtmlContent(),
            'css_content' => $entity->getCssContent(),
            'variables' => $entity->getVariables(),
            'orientation' => $entity->getOrientation(),
            'paper_size' => $entity->getPaperSize(),
            'is_active' => $entity->getIsActive(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model->load('model'));
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('ExportTemplate identifier not found');
        }

        return true;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, ExportTemplateEntity>
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['model', 'creator', 'updater']);

        if (! empty($filters['search'])) {
            $search = '%'.$filters['search'].'%';
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('name', 'like', $search)
                    ->orWhere('type', 'like', $search);
            });
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['model_id'])) {
            $query->where('model_id', $filters['model_id']);
        }

        $sortBy = $filters['sort_by'] ?? 'id';
        $sortDir = $filters['sort_dir'] ?? 'desc';

        $allowedSorts = ['id', 'name', 'type', 'orientation', 'paper_size', 'is_active', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir);
        } else {
            $query->orderBy('id', 'desc');
        }

        $perPage = $this->resolvePerPage($filters);

        return $query->paginate($perPage)
            ->through(fn (ExportTemplateModel $model): ExportTemplateEntity => $this->mapToEntity($model));
    }

    public function getTotalTemplates(): int
    {
        return $this->model->query()->count('*');
    }

    public function getTotalDeletedData(): int
    {
        return $this->model->onlyTrashed()->count();
    }

    public function getTotalHiddenData(): int
    {
        return $this->model->query()->where('is_active', false)->count('*');
    }

    private function mapToEntity(ExportTemplateModel $model): ExportTemplateEntity
    {
        return new ExportTemplateEntity(
            id: $model->id,
            name: $model->name,
            slug: $model->slug,
            type: $model->type,
            description: $model->description,
            html_content: $model->html_content,
            css_content: $model->css_content,
            variables: $model->variables ?? [],
            orientation: $model->orientation,
            paper_size: $model->paper_size,
            is_active: true,
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by,
            created_name: $model->creator?->username ?? $model->creator?->name,
            updated_name: $model->updater?->username ?? $model->updater?->name,
            model_id: $model->model_id,
            model_name: $model->model?->model_name,
            model_display_name: $model->model?->display_name ?? $model->model?->id
        );
    }
}
