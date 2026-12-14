<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\ContentRevision as ContentRevisionModel;
use App\Modules\Admin\Application\Contracts\Repositories\ContentRevisionRepositoryInterface;
use App\Modules\Admin\Domain\Entities\ContentRevision as ContentRevisionEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class ContentRevisionRepositoryImpl extends BaseRepository implements ContentRevisionRepositoryInterface
{
    protected ContentRevisionModel $model;

    public function __construct(ContentRevisionModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, ContentRevisionEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, ContentRevisionModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (ContentRevisionModel $model): ContentRevisionEntity => $this->mapToEntity($model))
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

    private function mapToEntity(ContentRevisionModel $model): ContentRevisionEntity
    {
        return new ContentRevisionEntity(
            id: $model->id,
            revisionable_type: $model->revisionable_type,
            revisionable_id: $model->revisionable_id,
            version_number: $model->version_number,
            snapshot: $model->snapshot,
            change_summary: $model->change_summary,
            created_at: $this->parseCarbon($model->created_at),
            created_by: $model->created_by
        );
    }
}
