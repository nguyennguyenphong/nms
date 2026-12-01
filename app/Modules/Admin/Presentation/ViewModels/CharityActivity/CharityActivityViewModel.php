<?php

namespace App\Modules\Admin\Presentation\ViewModels\CharityActivity;

use App\Modules\Admin\Domain\Entities\CharityActivity as CharityActivityEntity;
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
        public readonly string $code,
        public readonly ?int $fund_id,
        public readonly string $title,
        public readonly string $slug,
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
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $updated_name,
        public readonly ?string $fund_name,
        public readonly ?string $fund_code,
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
                id: $cs['id'] ?? null,
                content_type: $cs['content_type'] ?? null,
                content_id: $cs['content_id'] ?? null,
                status: (string) ($cs['status'] ?? 'published'),
                sort_order: $cs['sort_order'] ?? 1,
                is_public: $cs['is_public'] ?? 0,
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
                og_image: $cs['og_image'] ?? null,
                canonical_url: $cs['canonical_url'] ?? null,
                deleted_at: null,
                created_at: null,
                updated_at: null,
                created_by: null,
                updated_by: null,
                created_name: null,
                created_code: null,
                updated_name: null,
                updated_code: null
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
            code: $entity->getCode(),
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
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
            fund_name: $entity->getFundName(),
            fund_code: $entity->getFundCode(),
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
        return [
            'id' => $this->id,
            'code' => $this->code,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'type' => $this->type,
            'type_label' => match ($this->type) {
                'difficult_circumstances' => 'Hoàn cảnh khó khăn',
                'scholarship' => 'Khuyến học',
                'disaster_relief' => 'Cứu trợ thiên tai',
                'medical' => 'Y tế thiện nguyện',
                'building' => 'Xây dựng cầu đường',
                default => 'Khác',
            },
            'address' => $this->address,
            'target_amount' => $this->target_amount,
            'target_amount_formatted' => $this->target_amount ? number_format($this->target_amount, 0, ',', '.') . ' VNĐ' : 'Không giới hạn',
            'raised_amount' => $this->raised_amount,
            'raised_amount_formatted' => number_format($this->raised_amount, 0, ',', '.') . ' VNĐ',
            'start_date' => $this->start_date,
            'start_date_formatted' => format_date($this->start_date),
            'end_date' => $this->end_date,
            'end_date_formatted' => format_date($this->end_date),
            'status' => $this->status,
            'status_label' => match ($this->status) {
                'planned' => 'Lập kế hoạch',
                'ongoing' => 'Đang diễn ra',
                'completed' => 'Đã hoàn thành',
                'cancelled' => 'Đã hủy',
                default => 'Khác',
            },
            'status_badge' => match ($this->status) {
                'planned' => 'warning',
                'ongoing' => 'info',
                'completed' => 'success',
                'cancelled' => 'danger',
                default => 'secondary',
            },
            'thumbnail' => $this->thumbnail,
            'banner' => $this->banner,
            'fund_id' => $this->fund_id,
            'fund_name' => $this->fund_name,
            'fund_code' => $this->fund_code,
            'fund_url' => $this->fund_code ? route('admin.donation-fund.detail', $this->fund_code) : null,
            'created_name' => $this->created_name ?? '-',
            'updated_name' => $this->updated_name ?? '-',
            'created_at' => $this->created_at,
            'created_at_formatted' => format_datetime($this->created_at),
            'updated_at' => $this->updated_at,
            'updated_at_formatted' => format_datetime($this->updated_at),
            'detail_url' => $this->code ? route('admin.charity-activity.detail', $this->code) : null,
            'delete_url' => $this->code ? route('admin.charity-activity.delete', $this->code) : null,
            'export_pdf_url' => $this->code ? route('admin.charity-activity.export-pdf', $this->code) : null,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
