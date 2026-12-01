<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Domain\Entities\Bookmark as BookmarkEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Application\Contracts\Repositories\BookmarkRepositoryInterface;
use App\Models\Bookmark as BookmarkModel;
use Carbon\Carbon;

class BookmarkRepositoryImpl implements BookmarkRepositoryInterface
{
    protected BookmarkModel $model;

    public function __construct(BookmarkModel $model)
    {
        $this->model = $model;
    }

    /** @return BookmarkEntity[] */
    public function getAll(): array
    {
        return $this->model->query()
            ->orderBy('id', 'desc')
            ->get()
            ->map(fn (BookmarkModel $m) => $this->mapToEntity($m))
            ->all();
    }

    public function create(BookmarkEntity $entity): BookmarkEntity
    {
        $model = $this->model->create([
            'user_id' => $entity->getUserId(),
            'bookmarkable_type' => $entity->getBookmarkableType(),
            'bookmarkable_id' => $entity->getBookmarkableId(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): BookmarkEntity
    {
        $model = $this->model->find($id);
        if ($model === null) {
            throw new NotFoundException('Bookmark not found by id: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(BookmarkEntity $entity): BookmarkEntity
    {
        $model = $this->model->findOrFail($entity->getId());
        $model->fill([
            'user_id' => $entity->getUserId(),
            'bookmarkable_type' => $entity->getBookmarkableType(),
            'bookmarkable_id' => $entity->getBookmarkableId(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('Bookmark with identifier not found');
        }

        return true;
    }

    private function mapToEntity(BookmarkModel $m): BookmarkEntity
    {
        return new BookmarkEntity(
            id: $m->id,
            user_id: $m->user_id,
            bookmarkable_type: $m->bookmarkable_type,
            bookmarkable_id: $m->bookmarkable_id,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null
        );
    }
}
