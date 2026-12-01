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
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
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

            $code = ! empty($dto->code) ? $dto->code : null;
            $slug = ! empty($dto->slug)
                ? generate_unique_slug(new TempleNewsModel, $dto->slug)
                : generate_unique_slug(new TempleNewsModel, $dto->title);

            $entity = TempleNewsEntity::create(
                code: $code,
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
                        'is_public' => isset($settingData['is_public']) ? (int) $settingData['is_public'] : 1,
                        'is_featured' => isset($settingData['is_featured']) ? (int) $settingData['is_featured'] : 0,
                        'is_breaking' => isset($settingData['is_breaking']) ? (int) $settingData['is_breaking'] : 0,
                        'is_repeated' => isset($settingData['is_repeated']) ? (int) $settingData['is_repeated'] : 0,
                        'allow_comment' => isset($settingData['allow_comment']) ? (int) $settingData['allow_comment'] : 1,
                        'allow_share' => isset($settingData['allow_share']) ? (int) $settingData['allow_share'] : 1,
                        'allow_download' => isset($settingData['allow_download']) ? (int) $settingData['allow_download'] : 0,
                        'allow_print' => isset($settingData['allow_print']) ? (int) $settingData['allow_print'] : 0,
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

            return $this->repository->findByCode($created->getCode());
        });
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function findByCode(string $code): TempleNewsEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(TempleNewsDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto) {
            $existing = $this->repository->findByCode($dto->code);

            if (! $existing) {
                throw new NotFoundException('Temple news not found by code '.$dto->code);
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

            $modelInstance = TempleNewsModel::where('code', $dto->code)->first() ?? new TempleNewsModel;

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
                code: $dto->code,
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
                        'is_public' => isset($settingData['is_public']) ? (int) $settingData['is_public'] : 0,
                        'is_featured' => isset($settingData['is_featured']) ? (int) $settingData['is_featured'] : 0,
                        'is_breaking' => isset($settingData['is_breaking']) ? (int) $settingData['is_breaking'] : 0,
                        'is_repeated' => isset($settingData['is_repeated']) ? (int) $settingData['is_repeated'] : 0,
                        'allow_comment' => isset($settingData['allow_comment']) ? (int) $settingData['allow_comment'] : 0,
                        'allow_share' => isset($settingData['allow_share']) ? (int) $settingData['allow_share'] : 0,
                        'allow_download' => isset($settingData['allow_download']) ? (int) $settingData['allow_download'] : 0,
                        'allow_print' => isset($settingData['allow_print']) ? (int) $settingData['allow_print'] : 0,
                        'notification_method' => $settingData['notification_method'] ?? 'none',
                        'slug' => $settingSlug,
                        'meta_title' => $settingData['meta_title'] ?? null,
                        'meta_description' => $settingData['meta_description'] ?? null,
                        'meta_keywords' => $settingData['meta_keywords'] ?? null,
                        'updated_by' => $dto->updated_by,
                    ]
                );
            }

            return new UpdateResult($this->repository->findByCode($dto->code), true);
        });
    }

    public function delete(string $code): bool
    {
        return DB::transaction(function () use ($code) {
            $news = $this->repository->findByCode($code);

            if ($news->getContentSetting()) {
                ContentSetting::where('content_type', TempleNewsModel::class)
                    ->where('content_id', $news->getId())
                    ->delete();
            }

            return $this->repository->delete($code);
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
            || (int) ($esc['is_public'] ?? 1) !== (int) ($dsc['is_public'] ?? 1)
            || (int) ($esc['is_featured'] ?? 0) !== (int) ($dsc['is_featured'] ?? 0)
            || (int) ($esc['is_breaking'] ?? 0) !== (int) ($dsc['is_breaking'] ?? 0)
            || (int) ($esc['is_repeated'] ?? 0) !== (int) ($dsc['is_repeated'] ?? 0)
            || (int) ($esc['allow_comment'] ?? 1) !== (int) ($dsc['allow_comment'] ?? 1)
            || (int) ($esc['allow_share'] ?? 1) !== (int) ($dsc['allow_share'] ?? 1)
            || (int) ($esc['allow_download'] ?? 0) !== (int) ($dsc['allow_download'] ?? 0)
            || ($dto->remove_thumbnail && ! empty($entity->getThumbnail()))
            || ($dto->thumbnail !== null && $entity->getThumbnail() !== $dto->thumbnail)
            || ($dto->remove_banner && ! empty($entity->getBanner()))
            || ($dto->banner !== null && $entity->getBanner() !== $dto->banner)
            || ($esc['meta_title'] ?? '') !== ($dsc['meta_title'] ?? '')
            || ($esc['meta_description'] ?? '') !== ($dsc['meta_description'] ?? '')
            || ($esc['meta_keywords'] ?? '') !== ($dsc['meta_keywords'] ?? '');
    }
}
