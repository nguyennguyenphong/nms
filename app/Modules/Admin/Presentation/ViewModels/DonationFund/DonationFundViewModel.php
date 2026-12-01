<?php

namespace App\Modules\Admin\Presentation\ViewModels\DonationFund;

use JsonSerializable;

/**
 * View Model representing a Donation Fund for UI rendering and datatables.
 */
class DonationFundViewModel implements JsonSerializable
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?string $slug,
        public readonly ?string $fund_name,
        public readonly ?string $description,
        public readonly ?int $goal_amount,
        public readonly ?int $raised_amount,
        public readonly ?string $start_date,
        public readonly ?string $end_date,
        public readonly ?int $is_active,
        public readonly ?int $display_order,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $created_code,
        public readonly ?string $updated_name,
        public readonly ?string $updated_code
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            slug: method_exists($entity, 'getSlug') ? $entity->getSlug() : null,
            fund_name: $entity->getFundName(),
            description: $entity->getDescription(),
            goal_amount: $entity->getGoalAmount(),
            raised_amount: $entity->getRaisedAmount(),
            start_date: $entity->getStartDate()?->toDateTimeString(),
            end_date: $entity->getEndDate()?->toDateTimeString(),
            is_active: $entity->getIsActive(),
            display_order: $entity->getDisplayOrder(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode()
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
            'slug' => $this->slug,
            'fund_name' => $this->fund_name,
            'description' => $this->description,
            'goal_amount' => $this->goal_amount,
            'raised_amount' => $this->raised_amount,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_active' => $this->is_active,
            'is_active_label' => $this->is_active === 1 ? 'Hiển thị' : 'Ẩn',
            'is_active_badge' => $this->is_active === 1 ? 'success' : 'danger',
            'display_order' => $this->display_order,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_name' => $this->created_name ?? '-',
            'created_code' => $this->created_code,
            'updated_name' => $this->updated_name ?? '-',
            'updated_code' => $this->updated_code,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_at_formatted' => format_datetime($this->created_at),
            'updated_at_formatted' => format_datetime($this->updated_at),
            'detail_url' => $this->code ? route('admin.donation-fund.detail', $this->code) : null,
            'delete_url' => $this->code ? route('admin.donation-fund.delete', $this->code) : null,
        ];
    }

    /**
     * Specify data which should be serialized to JSON.
     *
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
