<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\ExportTemplate as ExportTemplateModel;
use App\Modules\Admin\Application\Contracts\Repositories\ExportTemplateRepositoryInterface;
use App\Modules\Admin\Domain\Entities\ExportTemplate as ExportTemplateEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;


class ExportTemplateRepositoryImpl implements ExportTemplateRepositoryInterface
{
    protected ExportTemplateModel $model;

    public function __construct(ExportTemplateModel $model)
    {
        $this->model = $model;
    }

    public function getAll(): array
    {
        /** @var Collection<int, ExportTemplateModel> $models */
        $models = $this->model->query()
            ->orderByDesc('updated_at')
            ->get();
        
        return $models
            ->map(fn (ExportTemplateModel $model): ExportTemplateEntity =>
                $this->mapToEntity($model)
            )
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

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        $query = $this->model->query()->with(['model', 'creator', 'updater']);

        if (! empty($filters['search'])) {
            $search = '%'.$filters['search'].'%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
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

        $perPage = $filters['per_page'] ?? 10;

        return $query->paginate($perPage)
            ->through(fn (ExportTemplateModel $m) => $this->mapToEntity($m));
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

    private function mapToEntity(ExportTemplateModel $m): ExportTemplateEntity
    {
        return new ExportTemplateEntity(
            id: $m->id,
            name: $m->name,
            slug: $m->slug,
            type: $m->type,
            description: $m->description,
            html_content: $m->html_content,
            css_content: $m->css_content,
            variables: $m->variables ?? [],
            orientation: $m->orientation,
            paper_size: $m->paper_size,
            is_active: $m->is_active ? 1 : 0,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->creator?->username ?? $m->creator?->name,
            updated_name: $m->updater?->username ?? $m->updater?->name,
            model_id: $m->model_id,
            model_name: $m->model?->model_name,
            model_display_name: $m->model?->display_name ?? $m->model?->id
        );
    }
}
