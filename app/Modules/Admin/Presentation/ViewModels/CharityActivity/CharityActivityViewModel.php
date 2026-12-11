<?php

namespace App\Modules\Admin\Presentation\ViewModels\CharityActivity;

use App\Modules\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;
use App\Modules\Admin\Domain\Enums\CharityActivityStatus;
use App\Modules\Admin\Domain\Enums\CharityActivityType;
use App\Modules\Admin\Presentation\ViewModels\ContentSetting\ContentSettingViewModel;
use JsonSerializable;

/**
 * Class CharityActivityViewModel
 *
 * View model representation of a CharityActivity entity for Blade rendering and JSON Datatables.
 */
class CharityActivityViewModel implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly ?int $fund_id,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly string $content,
        public readonly ?string $start_date,
        public readonly ?string $end_date,
        public readonly ?float $target_amount,
        public readonly float $raised_amount,
        public readonly string $status,
        public readonly ?string $thumbnail,
        public readonly ?string $banner,
        public readonly int $version,
        public readonly ?string $deleted_at,
        public readonly string $created_at,
        public readonly string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $updated_name,
        public readonly ?string $fund_name,
        public readonly ?ContentSettingViewModel $contentSetting = null,
        public readonly string $type = 'difficult_circumstances',
        public readonly ?string $address = null,
        public readonly ?array $tags = null,
        public readonly array $tag_ids = []
    ) {}

    public static function fromEntity(CharityActivityEntity $entity): self
    {
        $contentSettingVM = null;
        if ($entity->getContentSetting()) {
            $cs = $entity->getContentSetting();
            $contentSettingVM = new ContentSettingViewModel(
                id: (int) $cs['id'],
                content_type: (string) $cs['content_type'],
                content_id: (int) $cs['content_id'],
                status: (string) ($cs['status'] ?? 'published'),
                sort_order: $cs['sort_order'] ?? 1,
                is_public: $cs['is_public'] ?? 0,
                created_at: (string) $cs['created_at'],
                updated_at: (string) $cs['updated_at'],
                is_featured: $cs['is_featured'] ?? 0,
                is_breaking: $cs['is_breaking'] ?? 0,
                is_repeated: $cs['is_repeated'] ?? 0,
                allow_comment: $cs['allow_comment'] ?? 1,
                allow_share: $cs['allow_share'] ?? 1,
                allow_download: $cs['allow_download'] ?? 0,
                allow_print: $cs['allow_print'] ?? 0,
                notification_method: $cs['notification_method'] ?? 'none',
                meta_title: $cs['meta_title'] ?? null,
                slug: $cs['slug'] ?? '',
                meta_description: $cs['meta_description'] ?? null,
                meta_keywords: $cs['meta_keywords'] ?? null,
                canonical_url: $cs['canonical_url'] ?? null,
                deleted_at: null,
                created_by: null,
                updated_by: null,
                created_name: null,
                updated_name: null,
            );
        }

        $tagIds = [];
        if (! empty($entity->getTags())) {
            foreach ($entity->getTags() as $tag) {
                $tId = is_array($tag) ? ($tag['id'] ?? null) : ($tag->id ?? null);
                if ($tId !== null) {
                    $tagIds[] = (int) $tId;
                }
            }
        }

        return new self(
            id: $entity->getId(),
            fund_id: $entity->getFundId(),
            title: $entity->getTitle(),
            slug: $entity->getSlug(),
            description: $entity->getDescription(),
            content: $entity->getContent(),
            start_date: $entity->getStartDate(),
            end_date: $entity->getEndDate(),
            target_amount: $entity->getTargetAmount(),
            raised_amount: $entity->getRaisedAmount(),
            status: $entity->getStatus(),
            thumbnail: $entity->getThumbnail(),
            banner: $entity->getBanner(),
            version: $entity->getVersion(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
            fund_name: $entity->getFundName(),
            contentSetting: $contentSettingVM,
            type: $entity->getType(),
            address: $entity->getAddress(),
            tags: $entity->getTags(),
            tag_ids: $tagIds
        );
    }

    /**
     * Convert ViewModel to an array suitable for Datatables and API responses.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $contentSetting = $this->contentSetting ? [
            'id' => $this->contentSetting->id,
            'status' => $this->contentSetting->status,
            'sort_order' => $this->contentSetting->sort_order,
            'is_public' => (bool) $this->contentSetting->is_public,
            'is_featured' => (bool) $this->contentSetting->is_featured,
            'is_breaking' => (bool) $this->contentSetting->is_breaking,
            'is_repeated' => (bool) $this->contentSetting->is_repeated,
            'allow_comment' => (bool) $this->contentSetting->allow_comment,
            'allow_share' => (bool) $this->contentSetting->allow_share,
            'allow_download' => (bool) $this->contentSetting->allow_download,
            'allow_print' => (bool) $this->contentSetting->allow_print,
            'notification_method' => $this->contentSetting->notification_method,
            'slug' => $this->contentSetting->slug,
            'meta_title' => $this->contentSetting->meta_title,
            'meta_description' => $this->contentSetting->meta_description,
            'meta_keywords' => $this->contentSetting->meta_keywords,
            'canonical_url' => $this->contentSetting->canonical_url,
        ] : null;

        $rawKeywords = $contentSetting['meta_keywords'] ?? null;
        $metaKeywords = match (true) {
            is_array($rawKeywords) => array_values(array_filter(array_map('strval', $rawKeywords))),
            is_string($rawKeywords) && trim($rawKeywords) !== '' => array_values(array_filter(array_map('trim', explode(',', $rawKeywords)))),
            default => [],
        };

        $tags = array_map(
            static fn ($tag): array => [
                'id' => (int) (is_array($tag) ? ($tag['id'] ?? 0) : ($tag->id ?? 0)),
                'name' => (string) (is_array($tag) ? ($tag['name'] ?? '') : ($tag->name ?? '')),
                'slug' => (string) (is_array($tag) ? ($tag['slug'] ?? '') : ($tag->slug ?? '')),
            ],
            $this->tags ?? []
        );

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'type' => $this->type,
            'type_label' => CharityActivityType::tryFrom($this->type)?->label() ?? CharityActivityType::OTHER->label(),
            'address' => $this->address,
            'target_amount' => $this->target_amount,
            'target_amount_formatted' => $this->target_amount ? number_format($this->target_amount, 0, ',', '.').' VNĐ' : 'Không giới hạn',
            'raised_amount' => $this->raised_amount,
            'raised_amount_formatted' => number_format($this->raised_amount, 0, ',', '.').' VNĐ',
            'start_date' => $this->start_date,
            'start_date_formatted' => formatDate($this->start_date),
            'end_date' => $this->end_date,
            'end_date_formatted' => formatDate($this->end_date),
            'status' => $this->status,
            'status_label' => CharityActivityStatus::tryFrom($this->status)?->label() ?? CharityActivityStatus::PLANNED->label(),
            'status_badge' => CharityActivityStatus::tryFrom($this->status)?->badge() ?? CharityActivityStatus::PLANNED->badge(),
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'version' => $this->version,
            'content_setting' => $contentSetting,
            'is_public' => (bool) ($contentSetting['is_public'] ?? false),
            'is_featured' => (bool) ($contentSetting['is_featured'] ?? false),
            'is_breaking' => (bool) ($contentSetting['is_breaking'] ?? false),
            'is_repeated' => (bool) ($contentSetting['is_repeated'] ?? false),
            'allow_comment' => (bool) ($contentSetting['allow_comment'] ?? false),
            'allow_share' => (bool) ($contentSetting['allow_share'] ?? false),
            'allow_download' => (bool) ($contentSetting['allow_download'] ?? false),
            'allow_print' => (bool) ($contentSetting['allow_print'] ?? false),
            'meta_title' => $contentSetting['meta_title'] ?? null,
            'meta_slug' => $contentSetting['slug'] ?? null,
            'meta_description' => $contentSetting['meta_description'] ?? null,
            'meta_keywords' => $metaKeywords,
            'canonical_url' => $contentSetting['canonical_url'] ?? null,
            'fund_id' => $this->fund_id,
            'fund_name' => $this->fund_name,
            'fund_url' => $this->fund_id ? route('admin.donation-fund.detail', $this->fund_id) : null,
            'tags' => $tags,
            'tag_ids' => $this->tag_ids,
            'tag_names' => array_map(static fn (array $tag): string => $tag['name'], $tags),
            'created_name' => $this->created_name ?? '-',
            'updated_name' => $this->updated_name ?? '-',
            'created_at' => $this->created_at,
            'created_at_formatted' => formatDatetime($this->created_at),
            'updated_at' => $this->updated_at,
            'updated_at_formatted' => formatDatetime($this->updated_at),
            'detail_url' => $this->id ? route('admin.charity-activity.detail', $this->id) : null,
            'delete_confirmation_url' => $this->id ? route('admin.charity-activity.confirmDelete', $this->id) : null,
            'delete_url' => $this->id ? route('admin.charity-activity.delete', $this->id) : null,
            'export_pdf_url' => $this->id ? route('admin.charity-activity.export-pdf', $this->id) : null,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
