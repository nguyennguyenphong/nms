<?php

namespace App\Modules\Admin\Application\Services\TempleNews;

use App\Models\ContentSetting;
use App\Models\TempleNews as TempleNewsModel;
use App\Modules\Admin\Application\Contracts\Repositories\TempleNewsRepositoryInterface;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleNews\TempleNewsDTO;
use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TempleNewsService
{
    public function __construct(
        protected TempleNewsRepositoryInterface $repository
    ) {}

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(TempleNewsDTO $dto): TempleNewsEntity
    {
        return DB::transaction(function () use ($dto) {
            $sortOrder = (! empty($dto->content_setting['sort_order']) && (int) $dto->content_setting['sort_order'] > 0)
                ? (int) $dto->content_setting['sort_order']
                : ((int) ContentSetting::where('content_type', TempleNewsModel::class)->max('sort_order') + 1);

            $id = ! empty($dto->id) ? $dto->id : null;
            $slug = ! empty($dto->slug)
                ? generate_unique_slug(new TempleNewsModel, $dto->slug)
                : generate_unique_slug(new TempleNewsModel, $dto->title);

            $entity = TempleNewsEntity::create(
                category_id: $dto->category_id,
                title: $dto->title,
                slug: $slug,
                summary: $dto->summary,
                content: $dto->content,
                video_url: $dto->video_url,
                author_id: $dto->author_id,
                priority_level: $dto->priority_level,
                status: $dto->status,
                published_at: $dto->published_at ? Carbon::parse($dto->published_at) : ($dto->status === 'published' ? now() : null),
                thumbnail: $dto->thumbnail,
                banner: $dto->banner,
                content_setting: $dto->content_setting,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by,
                version: 1
            );

            $created = $this->repository->create($entity);

            if ($dto->content_setting) {
                $settingData = $dto->content_setting;
                $settingSlug = ($slug ?: Str::slug($dto->title)).'-settings';

                ContentSetting::updateOrCreate(
                    [
                        'content_type' => TempleNewsModel::class,
                        'content_id' => $created->getId(),
                    ],
                    [
                        'status' => $dto->status === 'published' ? 'published' : 'draft',
                        'sort_order' => $sortOrder,
                        'is_public' => $settingData['is_public'] ?? true,
                        'is_featured' => $settingData['is_featured'] ?? false,
                        'is_breaking' => $settingData['is_breaking'] ?? false,
                        'is_repeated' => $settingData['is_repeated'] ?? false,
                        'allow_comment' => $settingData['allow_comment'] ?? true,
                        'allow_share' => $settingData['allow_share'] ?? true,
                        'allow_download' => $settingData['allow_download'] ?? false,
                        'allow_print' => $settingData['allow_print'] ?? false,
                        'notification_method' => $settingData['notification_method'] ?? 'none',
                        'slug' => $settingSlug,
                        'meta_title' => $settingData['meta_title'] ?? null,
                        'meta_description' => $settingData['meta_description'] ?? null,
                        'meta_keywords' => $settingData['meta_keywords'] ?? null,
                        'created_by' => $dto->created_by,
                        'updated_by' => $dto->updated_by,
                    ]
                );
            }

            return $this->repository->findById($created->getId());
        });
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function findById(int $id): TempleNewsEntity
    {
        return $this->repository->findById($id);
    }

    public function update(TempleNewsDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto) {
            $existing = $this->repository->findById($dto->id);

            if (! $existing) {
                throw new NotFoundException('Temple news not found with ID '.$dto->id);
            }

            if ($existing->getVersion() !== $dto->version) {
                throw new ConcurrencyException(
                    'Dữ liệu đã được cập nhật bởi một phiên khác. Vui lòng tải lại trang và thử lại.'
                );
            }

            $currentSetting = $existing->getContentSetting();
            $sortOrder = (! empty($dto->content_setting['sort_order']) && (int) $dto->content_setting['sort_order'] > 0)
                ? (int) $dto->content_setting['sort_order']
                : ($currentSetting['sort_order'] ?? 1);

            $titleChanged = trim($existing->getTitle()) !== trim($dto->title);
            $slugManuallyChanged = ! empty($dto->slug) && Str::slug($dto->slug) !== $existing->getSlug();

            $modelInstance = TempleNewsModel::where('id', $dto->id)->first() ?? new TempleNewsModel;

            if ($slugManuallyChanged) {
                $slug = generate_unique_slug($modelInstance, $dto->slug);
            } elseif ($titleChanged || empty($dto->slug)) {
                $slug = generate_unique_slug($modelInstance, $dto->title);
            } else {
                $slug = $existing->getSlug();
            }

            if (! $this->hasChanges($existing, $dto, $sortOrder, $slug)) {
                return new UpdateResult($existing, false);
            }

            $thumbnail = $existing->getThumbnail();
            if ($dto->remove_thumbnail) {
                if ($thumbnail) {
                    $cleanPath = ltrim(str_replace('storage/', '', $thumbnail), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                $thumbnail = null;
            } elseif ($dto->thumbnail !== null) {
                if ($thumbnail && $thumbnail !== $dto->thumbnail) {
                    $cleanPath = ltrim(str_replace('storage/', '', $thumbnail), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                $thumbnail = $dto->thumbnail;
            }

            $banner = $existing->getBanner();
            if ($dto->remove_banner) {
                if ($banner) {
                    $cleanPath = ltrim(str_replace('storage/', '', $banner), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                $banner = null;
            } elseif ($dto->banner !== null) {
                if ($banner && $banner !== $dto->banner) {
                    $cleanPath = ltrim(str_replace('storage/', '', $banner), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                $banner = $dto->banner;
            }

            $publishedAt = $dto->published_at ? Carbon::parse($dto->published_at) : $existing->getPublishedAt();
            if ($dto->status === 'published' && empty($publishedAt)) {
                $publishedAt = now();
            }

            $entity = TempleNewsEntity::update(
                id: $existing->getId(),
                category_id: $dto->category_id,
                title: $dto->title,
                slug: $slug,
                summary: $dto->summary,
                content: $dto->content,
                video_url: $dto->video_url,
                author_id: $dto->author_id ?: $existing->getAuthorId(),
                priority_level: $dto->priority_level,
                view_count: $existing->getViewCount(),
                share_count: $existing->getShareCount(),
                comment_count: $existing->getCommentCount(),
                like_count: $existing->getLikeCount(),
                status: $dto->status,
                published_at: $publishedAt,
                thumbnail: $thumbnail,
                banner: $banner,
                content_setting: $dto->content_setting,
                updated_by: $dto->updated_by,
                version: $dto->version
            );

            $updated = $this->repository->update($entity);

            if ($dto->content_setting) {
                $settingData = $dto->content_setting;
                $settingSlug = ($slug ?: $existing->getSlug()).'-settings';

                ContentSetting::updateOrCreate(
                    [
                        'content_type' => TempleNewsModel::class,
                        'content_id' => $existing->getId(),
                    ],
                    [
                        'status' => $dto->status === 'published' ? 'published' : 'draft',
                        'sort_order' => $sortOrder,
                        'is_public' => $settingData['is_public'] ?? false,
                        'is_featured' => $settingData['is_featured'] ?? false,
                        'is_breaking' => $settingData['is_breaking'] ?? false,
                        'is_repeated' => $settingData['is_repeated'] ?? false,
                        'allow_comment' => $settingData['allow_comment'] ?? false,
                        'allow_share' => $settingData['allow_share'] ?? false,
                        'allow_download' => $settingData['allow_download'] ?? false,
                        'allow_print' => $settingData['allow_print'] ?? false,
                        'notification_method' => $settingData['notification_method'] ?? 'none',
                        'slug' => $settingSlug,
                        'meta_title' => $settingData['meta_title'] ?? null,
                        'meta_description' => $settingData['meta_description'] ?? null,
                        'meta_keywords' => $settingData['meta_keywords'] ?? null,
                        'updated_by' => $dto->updated_by,
                    ]
                );
            }

            return new UpdateResult($this->repository->findById($dto->id), true);
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $news = $this->repository->findById($id);

            if ($news->getContentSetting()) {
                ContentSetting::where('content_type', TempleNewsModel::class)
                    ->where('content_id', $news->getId())
                    ->delete();
            }

            return $this->repository->delete($id);
        });
    }

    public function getTotalNews(): int
    {
        return $this->repository->getTotalNews();
    }

    public function getTotalDeletedNews(): int
    {
        return $this->repository->getTotalDeletedNews();
    }

    public function getTotalHiddenNews(): int
    {
        return $this->repository->getTotalHiddenNews();
    }

    private function hasChanges(TempleNewsEntity $entity, TempleNewsDTO $dto, int $sortOrder, string $slug): bool
    {
        $esc = $entity->getContentSetting() ?? [];
        $dsc = $dto->content_setting ?? [];

        return $entity->getCategoryId() !== $dto->category_id
            || $entity->getTitle() !== $dto->title
            || $entity->getSlug() !== $slug
            || $entity->getSummary() !== $dto->summary
            || $entity->getContent() !== $dto->content
            || $entity->getVideoUrl() !== $dto->video_url
            || ($dto->author_id !== null && $entity->getAuthorId() !== $dto->author_id)
            || $entity->getPriorityLevel() !== $dto->priority_level
            || $entity->getStatus() !== $dto->status
            || ($dto->published_at && (! $entity->getPublishedAt() || ! $entity->getPublishedAt()->eq(Carbon::parse($dto->published_at))))
            || (int) ($esc['sort_order'] ?? 1) !== $sortOrder
            || ($esc['notification_method'] ?? 'none') !== ($dsc['notification_method'] ?? 'none')
            || (bool) ($esc['is_public'] ?? true) !== (bool) ($dsc['is_public'] ?? true)
            || (bool) ($esc['is_featured'] ?? false) !== (bool) ($dsc['is_featured'] ?? false)
            || (bool) ($esc['is_breaking'] ?? false) !== (bool) ($dsc['is_breaking'] ?? false)
            || (bool) ($esc['is_repeated'] ?? false) !== (bool) ($dsc['is_repeated'] ?? false)
            || (bool) ($esc['allow_comment'] ?? true) !== (bool) ($dsc['allow_comment'] ?? true)
            || (bool) ($esc['allow_share'] ?? true) !== (bool) ($dsc['allow_share'] ?? true)
            || (bool) ($esc['allow_download'] ?? false) !== (bool) ($dsc['allow_download'] ?? false)
            || ($dto->remove_thumbnail && ! empty($entity->getThumbnail()))
            || ($dto->thumbnail !== null && $entity->getThumbnail() !== $dto->thumbnail)
            || ($dto->remove_banner && ! empty($entity->getBanner()))
            || ($dto->banner !== null && $entity->getBanner() !== $dto->banner)
            || ($esc['meta_title'] ?? '') !== ($dsc['meta_title'] ?? '')
            || ($esc['meta_description'] ?? '') !== ($dsc['meta_description'] ?? '')
            || ($esc['meta_keywords'] ?? '') !== ($dsc['meta_keywords'] ?? '');
    }
}
