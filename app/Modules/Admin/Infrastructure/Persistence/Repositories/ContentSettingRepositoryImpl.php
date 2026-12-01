<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\ContentSetting as ContentSettingModel;
use App\Modules\Admin\Application\Contracts\Repositories\ContentSettingRepositoryInterface;
use App\Modules\Admin\Domain\Entities\ContentSetting as ContentSettingEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;


class ContentSettingRepositoryImpl implements ContentSettingRepositoryInterface
{
    protected ContentSettingModel $model;

    public function __construct(ContentSettingModel $model)
    {
        $this->model = $model;
    }

    public function findByPolymorphic(string $contentType, string $contentCode): ?ContentSettingEntity
    {
        $model = ContentSettingModel::query()
            ->where('content_type', $contentType)
            ->where('content_code', $contentCode)
            ->first();

        if (! $model) {
            return null;
        }

        return $this->mapToEntity($model);
    }

    /** @return ContentSettingEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, ContentSettingModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (ContentSettingModel $model): ContentSettingEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(ContentSettingEntity $entity): ContentSettingEntity
    {
        $model = $this->model->create([
            'content_type' => $entity->getContentType(),
            'content_id' => $entity->getContentId(),
            'status' => $entity->getStatus(),
            'sort_order' => $entity->getSortOrder(),
            'is_public' => $entity->getIsPublic(),
            'is_featured' => $entity->getIsFeatured() ?? 0,
            'is_breaking' => $entity->getIsBreaking(),
            'is_repeated' => $entity->getIsRepeated(),
            'allow_comment' => $entity->getAllowComment(),
            'allow_share' => $entity->getAllowShare(),
            'allow_download' => $entity->getAllowDownload(),
            'allow_print' => $entity->getAllowPrint(),
            'notification_method' => $entity->getNotificationMethod(),
            'meta_title' => $entity->getMetaTitle(),
            'slug' => $entity->getSlug(),
            'meta_description' => $entity->getMetaDescription(),
            'meta_keywords' => $entity->getMetaKeywords(),
            'og_image' => $entity->getOgImage(),
            'canonical_url' => $entity->getCanonicalUrl(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): ContentSettingEntity
    {
        $model = $this->model->find($id);
        if ($model === null) {
            throw new NotFoundException('ContentSetting not found by id: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(ContentSettingEntity $entity): ContentSettingEntity
    {
        $model = $this->model->findOrFail($entity->getId());
        $model->fill([
            'content_type' => $entity->getContentType(),
            'content_id' => $entity->getContentId(),
            'status' => $entity->getStatus(),
            'sort_order' => $entity->getSortOrder(),
            'is_public' => $entity->getIsPublic(),
            'is_featured' => $entity->getIsFeatured() ?? 0,
            'is_breaking' => $entity->getIsBreaking(),
            'is_repeated' => $entity->getIsRepeated(),
            'allow_comment' => $entity->getAllowComment(),
            'allow_share' => $entity->getAllowShare(),
            'allow_download' => $entity->getAllowDownload(),
            'allow_print' => $entity->getAllowPrint(),
            'notification_method' => $entity->getNotificationMethod(),
            'meta_title' => $entity->getMetaTitle(),
            'slug' => $entity->getSlug(),
            'meta_description' => $entity->getMetaDescription(),
            'meta_keywords' => $entity->getMetaKeywords(),
            'og_image' => $entity->getOgImage(),
            'canonical_url' => $entity->getCanonicalUrl(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('ContentSetting with identifier not found');
        }

        return true;
    }

    private function mapToEntity(ContentSettingModel $m): ContentSettingEntity
    {
        return new ContentSettingEntity(
            id: $m->id,
            content_type: $m->content_type,
            content_id: $m->content_id,
            status: $m->status,
            sort_order: $m->sort_order,
            is_featured: $m->is_featured ?? null,
            is_public: $m->is_public,
            is_breaking: $m->is_breaking,
            is_repeated: $m->is_repeated,
            allow_comment: $m->allow_comment,
            allow_share: $m->allow_share,
            allow_download: $m->allow_download,
            allow_print: $m->allow_print,
            notification_method: $m->notification_method,
            meta_title: $m->meta_title,
            slug: $m->slug,
            meta_description: $m->meta_description,
            meta_keywords: $m->meta_keywords ?? null,
            og_image: $m->og_image ?? null,
            canonical_url: $m->canonical_url ?? null,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by,
            created_name: $m->created_name ?? null,
            updated_name: $m->updated_name ?? null,
        );
    }
}
