<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\ContentRevision as ContentRevisionModel;
use App\Modules\Admin\Application\Contracts\Repositories\ContentRevisionRepositoryInterface;
use App\Modules\Admin\Domain\Entities\ContentRevision as ContentRevisionEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;


class ContentRevisionRepositoryImpl implements ContentRevisionRepositoryInterface
{
    protected ContentRevisionModel $model;

    public function __construct(ContentRevisionModel $model)
    {
        $this->model = $model;
    }

    /** @return ContentRevisionEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, ContentRevisionModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (ContentRevisionModel $model): ContentRevisionEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(ContentRevisionEntity $entity): ContentRevisionEntity
    {
        $model = $this->model->create([
            'revisionable_type' => $entity->getRevisionableType(),
            'revisionable_id' => $entity->getRevisionableId(),
            'version_number' => $entity->getVersionNumber(),
            'snapshot' => $entity->getSnapshot(),
            'change_summary' => $entity->getChangeSummary(),
            'created_by' => $entity->getCreatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): ContentRevisionEntity
    {
        $model = $this->model->find($id);
        if ($model === null) {
            throw new NotFoundException('ContentRevision not found by id: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(ContentRevisionEntity $entity): ContentRevisionEntity
    {
        $model = $this->model->findOrFail($entity->getId());
        $model->fill([
            'revisionable_type' => $entity->getRevisionableType(),
            'revisionable_id' => $entity->getRevisionableId(),
            'version_number' => $entity->getVersionNumber(),
            'snapshot' => $entity->getSnapshot(),
            'change_summary' => $entity->getChangeSummary(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('ContentRevision with identifier not found');
        }

        return true;
    }

    private function mapToEntity(ContentRevisionModel $m): ContentRevisionEntity
    {
        return new ContentRevisionEntity(
            id: $m->id,
            revisionable_type: $m->revisionable_type,
            revisionable_id: $m->revisionable_id,
            version_number: $m->version_number,
            snapshot: $m->snapshot,
            change_summary: $m->change_summary,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            created_by: $m->created_by
        );
    }
}
