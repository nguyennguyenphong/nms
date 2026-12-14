<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\DonationFund;

use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

/**
 * View Model representing a Donation Fund for UI rendering and datatables.
 */
class DonationFundViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly ?string $slug,
        public readonly string $fundName,
        public readonly ?string $description,
        public readonly ?float $goalAmount,
        public readonly float $raisedAmount,
        public readonly ?string $startDate,
        public readonly ?string $endDate,
        public readonly bool $isActive,
        public readonly int $displayOrder,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(DonationFundEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            slug: $entity->getSlug(),
            fundName: $entity->getFundName(),
            description: $entity->getDescription(),
            goalAmount: $entity->getGoalAmount(),
            raisedAmount: $entity->getRaisedAmount(),
            startDate: $entity->getStartDate()?->toDateString(),
            endDate: $entity->getEndDate()?->toDateString(),
            isActive: $entity->getIsActive(),
            displayOrder: $entity->getDisplayOrder(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()?->toDateTimeString() ?? '',
            updatedAt: $entity->getUpdatedAt()?->toDateTimeString() ?? '',
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $createdFormatted = self::formatNullableDatetime($this->createdAt);
        $updatedFormatted = self::formatNullableDatetime($this->updatedAt);

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'fund_name' => $this->fundName,
            'description' => $this->description,
            'goal_amount' => $this->goalAmount,
            'raised_amount' => $this->raisedAmount,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'is_active' => $this->isActive,
            'display_order' => $this->displayOrder,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
            'created_at' => $createdFormatted,
            'updated_at' => $updatedFormatted,
            'created_at_formatted' => $createdFormatted,
            'updated_at_formatted' => $updatedFormatted,
            'detail_url' => $this->id ? route('admin.donation-fund.detail', $this->id) : null,
            'delete_url' => $this->id ? route('admin.donation-fund.delete', $this->id) : null,
            'delete_confirmation_url' => $this->id ? route('admin.donation-fund.confirmDelete', $this->id) : null,
        ];
    }
}
