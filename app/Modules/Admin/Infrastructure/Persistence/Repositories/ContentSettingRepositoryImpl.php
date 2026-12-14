<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\ContentSetting as ContentSettingModel;
use App\Modules\Admin\Application\Contracts\Repositories\ContentSettingRepositoryInterface;
use App\Modules\Admin\Domain\Entities\ContentSetting as ContentSettingEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class ContentSettingRepositoryImpl extends BaseRepository implements ContentSettingRepositoryInterface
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

    /**
     * @return array<int, ContentSettingEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, ContentSettingModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (ContentSettingModel $model): ContentSettingEntity => $this->mapToEntity($model))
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

    private function mapToEntity(ContentSettingModel $model): ContentSettingEntity
    {
        return new ContentSettingEntity(
            id: $model->id,
            contentType: $model->content_type,
            contentId: $model->content_id,
            status: $model->status,
            sortOrder: $model->sort_order,
            isFeatured: $model->is_featured ?? null,
            isPublic: $model->is_public,
            isBreaking: $model->is_breaking,
            isRepeated: $model->is_repeated,
            allowComment: $model->allow_comment,
            allowShare: $model->allow_share,
            allowDownload: $model->allow_download,
            allowPrint: $model->allow_print,
            notificationMethod: $model->notification_method,
            metaTitle: $model->meta_title,
            slug: $model->slug,
            metaDescription: $model->meta_description,
            metaKeywords: $model->meta_keywords ?? null,
            canonicalUrl: $model->canonical_url ?? null,
            deletedAt: $this->parseCarbon($model->deleted_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by,
            createdName: $model->created_name ?? null,
            updatedName: $model->updated_name ?? null,
        );
    }
}
