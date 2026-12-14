<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNews;

use App\Modules\Admin\Application\DTOs\TempleNews\TempleNewsDTO;
use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use Carbon\Carbon;

class TempleNewsChangeDetector
{
    public function __construct(
        private readonly TempleNewsContentSettingHelper $contentSettingHelper,
    ) {}

    public function hasChanges(TempleNewsEntity $entity, TempleNewsDTO $dto, int $sortOrder, string $slug): bool
    {
        return $this->hasCoreFieldsChanged($entity, $dto, $slug)
            || $this->hasMetaChanged($entity, $dto)
            || $this->hasMediaChanged($entity, $dto)
            || ($dto->contentSetting !== null && $this->contentSettingHelper->hasChanged($entity->getContentSetting(), $dto->contentSetting, $sortOrder));
    }

    private function hasCoreFieldsChanged(TempleNewsEntity $entity, TempleNewsDTO $dto, string $slug): bool
    {
        return $entity->getCategoryId() !== $dto->categoryId
            || trim($entity->getTitle()) !== trim($dto->title)
            || $entity->getSlug() !== $slug
            || trim($entity->getSummary()) !== trim($dto->summary)
            || $entity->getContent() !== $dto->content
            || (string) $entity->getVideoUrl() !== (string) $dto->videoUrl
            || $entity->getPriorityLevel() !== $dto->priorityLevel
            || $entity->getStatus() !== $dto->status;
    }

    private function hasMetaChanged(TempleNewsEntity $entity, TempleNewsDTO $dto): bool
    {
        $existingAuthorId = $entity->getAuthorId();
        $newAuthorId = $dto->authorId ?? $existingAuthorId;

        $existingPublishedAt = $entity->getPublishedAt()?->format('Y-m-d H:i:s');
        $newPublishedAt = $dto->publishedAt ? Carbon::parse($dto->publishedAt)->format('Y-m-d H:i:s') : null;

        return $existingAuthorId !== $newAuthorId
            || $existingPublishedAt !== $newPublishedAt;
    }

    private function hasMediaChanged(TempleNewsEntity $entity, TempleNewsDTO $dto): bool
    {
        if ($dto->removeThumbnail || $dto->removeBanner) {
            return true;
        }

        if ($dto->thumbnail !== null && $dto->thumbnail !== $entity->getThumbnail()) {
            return true;
        }

        return $dto->banner !== null && $dto->banner !== $entity->getBanner();
    }
}
