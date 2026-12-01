<?php

namespace App\Modules\Admin\Application\Services\CharityActivity;

use App\Models\CharityActivity as CharityActivityModel;
use App\Models\ContentSetting;
use App\Models\TempleModelHasMedia;
use App\Models\TempleTag;
use App\Modules\Admin\Application\Contracts\Repositories\CharityActivityRepositoryInterface;
use App\Modules\Admin\Application\DTOs\CharityActivity\CharityActivityDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Infrastructure\Jobs\ProcessCharityActivityImage;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Class CharityActivityService
 *
 * Handles domain business logic, transactions, and changes detection for charity activities.
 */
class CharityActivityService
{
    public function __construct(private readonly CharityActivityRepositoryInterface $repository) {}

    /**
     * Get all charity activities.
     *
     * @return CharityActivityEntity[]
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    /**
     * Create a new charity activity record.
     */
    public function create(CharityActivityDTO $dto): CharityActivityEntity
    {
        return DB::transaction(function () use ($dto) {
            $entity = CharityActivityEntity::create(
                code: $dto->code ?? '',
                fund_id: $dto->fund_id,
                title: $dto->title,
                slug: $dto->slug ?? '',
                description: $dto->description,
                content: $dto->content,
                start_date: $dto->start_date,
                end_date: $dto->end_date,
                target_amount: $dto->target_amount,
                status: $dto->status,
                thumbnail: $dto->thumbnail,
                banner: $dto->banner,
                content_setting: $dto->content_setting,
                version: 1,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by,
                type: $dto->type,
                address: $dto->address,
                tags: $dto->tags
            );

            $created = $this->repository->create($entity);

            if (! empty($dto->tags)) {
                $this->syncTags($created->getId(), $dto->tags, $dto->created_by);
                $created = $this->repository->findByCode($created->getCode());
            }

            if ($dto->content_setting) {
                $settingData = $dto->content_setting;
                $slug = ($dto->slug ?: $created->getSlug()).'-settings';
                $settingStatus = $dto->status === 'planned' ? 'draft' : ($dto->status === 'completed' ? 'completed' : ($dto->status === 'cancelled' ? 'cancelled' : 'published'));
                ContentSetting::updateOrCreate(
                    [
                        'content_type' => CharityActivityModel::class,
                        'content_id' => $created->getId(),
                    ],
                    [
                        'status' => $settingStatus,
                        'sort_order' => $settingData['sort_order'] ?? 1,
                        'is_public' => $settingData['is_public'] ?? 0,
                        'is_featured' => $settingData['is_featured'] ?? 0,
                        'is_breaking' => $settingData['is_breaking'] ?? 0,
                        'is_repeated' => $settingData['is_repeated'] ?? 0,
                        'allow_comment' => $settingData['allow_comment'] ?? 1,
                        'allow_share' => $settingData['allow_share'] ?? 1,
                        'allow_download' => $settingData['allow_download'] ?? 0,
                        'allow_print' => $settingData['allow_print'] ?? 0,
                        'notification_method' => $settingData['notification_method'] ?? 'none',
                        'slug' => $slug,
                        'meta_title' => $settingData['meta_title'] ?? null,
                        'meta_description' => $settingData['meta_description'] ?? null,
                        'meta_keywords' => $settingData['meta_keywords'] ?? null,
                        'created_by' => $dto->created_by,
                        'updated_by' => $dto->updated_by,
                    ]
                );
            }

            if ($dto->thumbnail && (str_contains($dto->thumbnail, 'temp') || ! str_starts_with($dto->thumbnail, 'storage/charity-activities/'))) {
                ProcessCharityActivityImage::dispatchSync(
                    tempPath: $dto->thumbnail,
                    charityActivityId: $created->getId(),
                    collection: 'thumbnail'
                );
            }

            if ($dto->banner && (str_contains($dto->banner, 'temp') || ! str_starts_with($dto->banner, 'storage/charity-activities/'))) {
                ProcessCharityActivityImage::dispatchSync(
                    tempPath: $dto->banner,
                    charityActivityId: $created->getId(),
                    collection: 'banner'
                );
            }

            return $created;
        });
    }

    /**
     * Find a charity activity by its external code.
     */
    public function findByCode(string $code): CharityActivityEntity
    {
        return $this->repository->findByCode($code);
    }

    /**
     * Update an existing charity activity with optimistic locking check.
     */
    public function update(CharityActivityDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto) {
            $existing = $this->repository->findByCode($dto->code);

            if (! $existing) {
                throw new NotFoundException('Charity activity not found by code: '.$dto->code);
            }

            $titleChanged = trim($existing->getTitle()) !== trim($dto->title);
            $slugManuallyChanged = ! empty($dto->slug) && Str::slug($dto->slug) !== $existing->getSlug();

            if ($slugManuallyChanged) {
                $slug = Str::slug($dto->slug);
            } elseif ($titleChanged) {
                $modelInstance = CharityActivityModel::where('code', $dto->code)->first();
                if ($modelInstance) {
                    $slug = generate_unique_slug($modelInstance, $dto->title);
                } else {
                    $slug = Str::slug($dto->title);
                }
            } else {
                $slug = $existing->getSlug();
            }

            if (! $this->hasChanges($existing, $dto, $slug)) {
                return new UpdateResult($existing, false);
            }

            $thumbnail = $existing->getThumbnail();
            if ($dto->remove_thumbnail) {
                if ($thumbnail) {
                    $cleanPath = ltrim(str_replace('storage/', '', $thumbnail), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                TempleModelHasMedia::where('model_type', CharityActivityModel::class)
                    ->where('model_id', $existing->getId())
                    ->where('collection_name', 'thumbnail')
                    ->delete();
                $thumbnail = null;
            } elseif ($dto->thumbnail !== null) {
                $thumbnail = $dto->thumbnail;
            }

            $banner = $existing->getBanner();
            if ($dto->remove_banner) {
                if ($banner) {
                    $cleanPath = ltrim(str_replace('storage/', '', $banner), '/');
                    Storage::disk('public')->delete($cleanPath);
                }
                TempleModelHasMedia::where('model_type', CharityActivityModel::class)
                    ->where('model_id', $existing->getId())
                    ->where('collection_name', 'banner')
                    ->delete();
                $banner = null;
            } elseif ($dto->banner !== null) {
                $banner = $dto->banner;
            }

            $entity = CharityActivityEntity::update(
                id: $existing->getId(),
                code: $dto->code,
                fund_id: $dto->fund_id,
                title: $dto->title,
                slug: $slug,
                description: $dto->description,
                content: $dto->content,
                start_date: $dto->start_date,
                end_date: $dto->end_date,
                target_amount: $dto->target_amount,
                status: $dto->status,
                thumbnail: $thumbnail,
                banner: $banner,
                content_setting: $dto->content_setting ?? $existing->getContentSetting(),
                version: $dto->version,
                updated_by: $dto->updated_by,
                type: $dto->type,
                address: $dto->address,
                tags: $dto->tags
            );

            $updated = $this->repository->update($entity);

            if ($dto->tags !== null) {
                $this->syncTags($existing->getId(), $dto->tags, $dto->updated_by);
                $updated = $this->repository->findByCode($updated->getCode());
            }

            if ($dto->content_setting) {
                $settingData = $dto->content_setting;
                $settingSlug = ($slug ?: $existing->getSlug()).'-settings';
                $settingStatus = $dto->status === 'planned' ? 'draft' : ($dto->status === 'completed' ? 'completed' : ($dto->status === 'cancelled' ? 'cancelled' : 'published'));
                ContentSetting::updateOrCreate(
                    [
                        'content_type' => CharityActivityModel::class,
                        'content_id' => $existing->getId(),
                    ],
                    [
                        'status' => $settingStatus,
                        'sort_order' => $settingData['sort_order'] ?? 1,
                        'is_public' => $settingData['is_public'] ?? 1,
                        'is_featured' => $settingData['is_featured'] ?? 0,
                        'is_breaking' => $settingData['is_breaking'] ?? 0,
                        'is_repeated' => $settingData['is_repeated'] ?? 0,
                        'allow_comment' => $settingData['allow_comment'] ?? 1,
                        'allow_share' => $settingData['allow_share'] ?? 1,
                        'allow_download' => $settingData['allow_download'] ?? 0,
                        'allow_print' => $settingData['allow_print'] ?? 0,
                        'notification_method' => $settingData['notification_method'] ?? 'none',
                        'slug' => $settingSlug,
                        'meta_title' => $settingData['meta_title'] ?? null,
                        'meta_description' => $settingData['meta_description'] ?? null,
                        'meta_keywords' => $settingData['meta_keywords'] ?? null,
                        'updated_by' => $dto->updated_by,
                    ]
                );
            }

            if ($dto->thumbnail && (str_contains($dto->thumbnail, 'temp') || ! str_starts_with($dto->thumbnail, 'storage/charity-activities/'))) {
                ProcessCharityActivityImage::dispatchSync(
                    tempPath: $dto->thumbnail,
                    charityActivityId: $updated->getId(),
                    collection: 'thumbnail',
                    oldPath: $existing->getThumbnail()
                );
            }

            if ($dto->banner && (str_contains($dto->banner, 'temp') || ! str_starts_with($dto->banner, 'storage/charity-activities/'))) {
                ProcessCharityActivityImage::dispatchSync(
                    tempPath: $dto->banner,
                    charityActivityId: $updated->getId(),
                    collection: 'banner',
                    oldPath: $existing->getBanner()
                );
            }

            return new UpdateResult($updated, true);
        });
    }

    /**
     * Delete a charity activity record by code.
     */
    public function delete(string $code): bool
    {
        return DB::transaction(function () use ($code) {
            $activity = CharityActivityModel::where('code', $code)->first();
            if ($activity) {
                ContentSetting::where('content_type', CharityActivityModel::class)
                    ->where('content_id', $activity->id)
                    ->delete();
            }

            return $this->repository->delete($code);
        });
    }

    /**
     * Get paginated charity activities.
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    /**
     * Get total count of activities.
     */
    public function getTotalActivities(): int
    {
        return $this->repository->getTotalActivities();
    }

    /**
     * Get total count of soft-deleted activities.
     */
    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    /**
     * Get total count of cancelled activities.
     */
    public function getTotalHiddenData(): int
    {
        return $this->repository->getTotalHiddenData();
    }

    /**
     * Update charity activity status with optimistic concurrency control.
     */
    public function updateStatus(string $code, string $status, ?int $userId = null, ?int $version = null): CharityActivityEntity
    {
        return DB::transaction(function () use ($code, $status, $userId, $version) {
            return $this->repository->quickStatusUpdate($code, $status, $userId, $version);
        });
    }

    /**
     * Check if DTO carries modified values compared to existing entity.
     */
    private function hasChanges(CharityActivityEntity $existing, CharityActivityDTO $dto, string $slug): bool
    {
        if ($existing->getFundId() !== $dto->fund_id) {
            return true;
        }

        if (trim((string) $existing->getTitle()) !== trim((string) $dto->title)) {
            return true;
        }

        if ($existing->getSlug() !== $slug) {
            return true;
        }

        $existingDesc = $existing->getDescription() !== null ? str_replace(["\r\n", "\r"], "\n", trim($existing->getDescription())) : '';
        $dtoDesc = $dto->description !== null ? str_replace(["\r\n", "\r"], "\n", trim($dto->description)) : '';
        if ($existingDesc !== $dtoDesc) {
            return true;
        }

        $existingContent = str_replace(["\r\n", "\r"], "\n", trim($existing->getContent()));
        $dtoContent = str_replace(["\r\n", "\r"], "\n", trim($dto->content));
        if ($existingContent !== $dtoContent) {
            return true;
        }

        $existingStart = $existing->getStartDate() ? Carbon::parse($existing->getStartDate())->format('Y-m-d') : null;
        $dtoStart = $dto->start_date ? Carbon::parse($dto->start_date)->format('Y-m-d') : null;
        if ($existingStart !== $dtoStart) {
            return true;
        }

        $existingEnd = $existing->getEndDate() ? Carbon::parse($existing->getEndDate())->format('Y-m-d') : null;
        $dtoEnd = $dto->end_date ? Carbon::parse($dto->end_date)->format('Y-m-d') : null;
        if ($existingEnd !== $dtoEnd) {
            return true;
        }

        $existingTarget = $existing->getTargetAmount() !== null ? (float) $existing->getTargetAmount() : null;
        $dtoTarget = $dto->target_amount !== null ? (float) $dto->target_amount : null;
        if ($existingTarget === null && $dtoTarget !== null) {
            return true;
        }
        if ($existingTarget !== null && $dtoTarget === null) {
            return true;
        }
        if ($existingTarget !== null && $dtoTarget !== null && abs($existingTarget - $dtoTarget) > 0.0001) {
            return true;
        }

        if ($existing->getStatus() !== $dto->status) {
            return true;
        }

        if (trim((string) $existing->getType()) !== trim((string) $dto->type)) {
            return true;
        }

        if (trim((string) $existing->getAddress()) !== trim((string) $dto->address)) {
            return true;
        }

        if ($dto->remove_thumbnail && ! empty($existing->getThumbnail())) {
            return true;
        }

        if ($dto->remove_banner && ! empty($existing->getBanner())) {
            return true;
        }

        if ($dto->thumbnail !== null && $existing->getThumbnail() !== $dto->thumbnail) {
            return true;
        }

        if ($dto->banner !== null && $existing->getBanner() !== $dto->banner) {
            return true;
        }

        if ($dto->content_setting !== null) {
            $esc = $existing->getContentSetting() ?? [];
            $dsc = $dto->content_setting;

            if (
                (int) ($esc['sort_order'] ?? 1) !== (int) ($dsc['sort_order'] ?? 1)
                || trim((string) ($esc['notification_method'] ?? 'none')) !== trim((string) ($dsc['notification_method'] ?? 'none'))
                || (int) ($esc['is_public'] ?? 1) !== (int) ($dsc['is_public'] ?? 1)
                || (int) ($esc['is_featured'] ?? 0) !== (int) ($dsc['is_featured'] ?? 0)
                || (int) ($esc['is_breaking'] ?? 0) !== (int) ($dsc['is_breaking'] ?? 0)
                || (int) ($esc['is_repeated'] ?? 0) !== (int) ($dsc['is_repeated'] ?? 0)
                || (int) ($esc['allow_comment'] ?? 1) !== (int) ($dsc['allow_comment'] ?? 1)
                || (int) ($esc['allow_share'] ?? 1) !== (int) ($dsc['allow_share'] ?? 1)
                || (int) ($esc['allow_download'] ?? 0) !== (int) ($dsc['allow_download'] ?? 0)
                || trim((string) ($esc['meta_title'] ?? '')) !== trim((string) ($dsc['meta_title'] ?? ''))
                || trim((string) ($esc['meta_description'] ?? '')) !== trim((string) ($dsc['meta_description'] ?? ''))
                || trim((string) ($esc['meta_keywords'] ?? '')) !== trim((string) ($dsc['meta_keywords'] ?? ''))
            ) {
                return true;
            }
        }

        if ($dto->tags !== null) {
            $existingTagIds = [];
            if (! empty($existing->getTags())) {
                foreach ($existing->getTags() as $t) {
                    $existingTagIds[] = (int) (is_array($t) ? ($t['id'] ?? 0) : ($t->id ?? 0));
                }
            }
            sort($existingTagIds);

            $resolvedTagIds = $this->resolveTagIds($dto->tags, null, false);
            sort($resolvedTagIds);

            if ($existingTagIds !== $resolvedTagIds) {
                return true;
            }
        }

        return false;
    }

    /**
     * Synchronize tags for a charity activity.
     */
    private function syncTags(int $activityId, array $tags, ?int $userId): void
    {
        $activity = CharityActivityModel::find($activityId);
        if (! $activity) {
            return;
        }

        $tagIds = $this->resolveTagIds($tags, $userId, true);
        $activity->tags()->sync($tagIds);
    }

    /**
     * Resolve tag IDs from input (existing IDs or tag names).
     *
     * @return int[]
     */
    private function resolveTagIds(array $tags, ?int $userId, bool $createIfMissing): array
    {
        $tagIds = [];
        foreach ($tags as $tagItem) {
            $tagItem = trim((string) $tagItem);
            if ($tagItem === '') {
                continue;
            }

            if (is_numeric($tagItem)) {
                $existing = TempleTag::find((int) $tagItem);
                if ($existing) {
                    $tagIds[] = (int) $existing->id;

                    continue;
                }
            }

            $existing = TempleTag::where('name', $tagItem)
                ->orWhere('slug', Str::slug($tagItem))
                ->first();

            if ($existing) {
                $tagIds[] = (int) $existing->id;
            } elseif ($createIfMissing) {
                $newTag = TempleTag::create([
                    'name' => $tagItem,
                    'slug' => generate_unique_slug(new TempleTag, $tagItem),
                    'code' => generate_external_code(new TempleTag, 'code'),
                    'created_by' => $userId,
                    'updated_by' => $userId,
                ]);
                $tagIds[] = (int) $newTag->id;
            } else {
                // Flag new tag that doesn't exist yet as unique negative int for dirty check
                $tagIds[] = -abs(crc32($tagItem));
            }
        }

        return array_values(array_unique($tagIds));
    }
}
