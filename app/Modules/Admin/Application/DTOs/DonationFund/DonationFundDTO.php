<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\DonationFund;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/**
 * Data transfer object for DonationFund operations.
 */
class DonationFundDTO extends BaseDTO
{
    public function __construct(
        public readonly string $fundName,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?float $goalAmount,
        public readonly ?float $raisedAmount,
        public readonly ?string $startDate,
        public readonly ?string $endDate,
        public readonly bool $isActive,
        public readonly ?int $displayOrder,
        public readonly ?int $updatedBy,
        public readonly ?int $createdBy = null,
        public readonly ?int $id = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /**
     * Build the DTO for the create workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forCreate(array $data, ?int $userId): self
    {
        return self::fromArray($data, $userId, id: null, createdBy: $userId, version: null, operation: 'create');
    }

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        return self::fromArray(
            $data,
            $userId,
            id: $id,
            createdBy: null,
            version: (int) ($data['version'] ?? 1),
            operation: 'update',
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private static function fromArray(
        array $data,
        ?int $userId,
        ?int $id,
        ?int $createdBy,
        ?int $version,
        string $operation,
    ): self {
        return new self(
            fundName: (string) $data['fund_name'],
            slug: self::normalizeNullableString($data['slug'] ?? null),
            description: self::normalizeNullableString($data['description'] ?? null),
            goalAmount: self::parseNullableFloat($data['goal_amount'] ?? null),
            raisedAmount: self::parseNullableFloat($data['raised_amount'] ?? null) ?? 0.0,
            startDate: self::normalizeNullableString($data['start_date'] ?? null),
            endDate: self::normalizeNullableString($data['end_date'] ?? null),
            isActive: self::parseBool($data['is_active'] ?? null, true),
            displayOrder: self::parsePositiveInt($data['display_order'] ?? null),
            updatedBy: $userId,
            createdBy: $createdBy,
            id: $id,
            version: $version,
            operation: $operation,
        );
    }
}
