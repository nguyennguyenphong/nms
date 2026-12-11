<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\DonationFund;

use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;
use JsonSerializable;

/**
 * View Model representing a Donation Fund for UI rendering and datatables.
 */
class DonationFundViewModel implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly ?string $slug,
        public readonly string $fund_name,
        public readonly ?string $description,
        public readonly ?float $goal_amount,
        public readonly float $raised_amount,
        public readonly ?string $start_date,
        public readonly ?string $end_date,
        public readonly bool $is_active,
        public readonly int $display_order,
        public readonly ?string $deleted_at,
        public readonly string $created_at,
        public readonly string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $updated_name,
    ) {}

    public static function fromEntity(DonationFundEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            slug: $entity->getSlug(),
            fund_name: $entity->getFundName(),
            description: $entity->getDescription(),
            goal_amount: $entity->getGoalAmount(),
            raised_amount: $entity->getRaisedAmount(),
            start_date: $entity->getStartDate()?->toDateString(),
            end_date: $entity->getEndDate()?->toDateString(),
            is_active: $entity->getIsActive(),
            display_order: $entity->getDisplayOrder(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updated_at: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $createdFormatted = $this->created_at !== '' ? formatDatetime($this->created_at) : null;
        $updatedFormatted = $this->updated_at !== '' ? formatDatetime($this->updated_at) : null;

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'fund_name' => $this->fund_name,
            'description' => $this->description,
            'goal_amount' => $this->goal_amount,
            'raised_amount' => $this->raised_amount,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_active' => $this->is_active,
            'display_order' => $this->display_order,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_name' => $this->created_name,
            'updated_name' => $this->updated_name,
            'created_at' => $createdFormatted,
            'updated_at' => $updatedFormatted,
            'created_at_formatted' => $createdFormatted,
            'updated_at_formatted' => $updatedFormatted,
            'detail_url' => $this->id ? route('admin.donation-fund.detail', $this->id) : null,
            'delete_url' => $this->id ? route('admin.donation-fund.delete', $this->id) : null,
            'delete_confirmation_url' => $this->id ? route('admin.donation-fund.confirmDelete', $this->id) : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
