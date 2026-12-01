<?php

namespace App\Modules\Admin\Application\DTOs\DonationFund;

/** Data transfer object for DonationFund operations. */
class DonationFundDTO
{
    public function __construct(
        public readonly string $fund_name,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly ?float $goal_amount,
        public readonly ?float $raised_amount,
        public readonly ?string $start_date,
        public readonly ?string $end_date,
        public readonly bool $is_active,
        public readonly ?int $display_order,
        public readonly ?int $updated_by,
        public readonly ?int $created_by = null,
        public readonly ?int $id = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            fund_name: (string) $data['fund_name'],
            slug: ! empty($data['slug']) ? (string) $data['slug'] : null,
            description: $data['description'] ?? null,
            goal_amount: isset($data['goal_amount']) && $data['goal_amount'] !== '' ? (float) $data['goal_amount'] : null,
            raised_amount: isset($data['raised_amount']) && $data['raised_amount'] !== '' ? (float) $data['raised_amount'] : 0.0,
            start_date: ! empty($data['start_date']) ? (string) $data['start_date'] : null,
            end_date: ! empty($data['end_date']) ? (string) $data['end_date'] : null,
            is_active: isset($data['is_active']) ? (bool) $data['is_active'] : true,
            display_order: ! empty($data['display_order']) ? (int) $data['display_order'] : null,
            created_by: $userId,
            updated_by: $userId,
            operation: 'create');
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        return new self(
            id: $id,
            fund_name: (string) $data['fund_name'],
            slug: ! empty($data['slug']) ? (string) $data['slug'] : null,
            description: $data['description'] ?? null,
            goal_amount: isset($data['goal_amount']) && $data['goal_amount'] !== '' ? (float) $data['goal_amount'] : null,
            raised_amount: isset($data['raised_amount']) && $data['raised_amount'] !== '' ? (float) $data['raised_amount'] : 0.0,
            start_date: ! empty($data['start_date']) ? (string) $data['start_date'] : null,
            end_date: ! empty($data['end_date']) ? (string) $data['end_date'] : null,
            is_active: isset($data['is_active']) ? (bool) $data['is_active'] : true,
            display_order: ! empty($data['display_order']) ? (int) $data['display_order'] : null,
            version: (int) ($data['version'] ?? 1),
            updated_by: $userId,
            operation: 'update');
    }
}
