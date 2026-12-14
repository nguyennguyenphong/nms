<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use App\Modules\Admin\Domain\Entities\Concerns\HasAuditMetadata;
use App\Modules\Admin\Domain\ValueObjects\AuditMetadata;
use Carbon\Carbon;

class ActivityLog extends BaseEntity
{
    use HasAuditMetadata;

    private ?int $userId;

    private string $action;

    private string $modelType;

    private ?string $modelName;

    private int $recordId;

    private ?string $description;

    private ?array $oldValues;

    private ?array $newValues;

    private ?string $ipAddress;

    private ?string $userAgent;

    private string $status;

    private ?string $errorMessage;

    public function __construct(
        int $id,
        ?int $user_id,
        string $action,
        string $model_type,
        ?string $model_name,
        int $record_id,
        ?string $description,
        ?array $old_values,
        ?array $new_values,
        ?string $ip_address,
        ?string $user_agent,
        string $status,
        ?string $error_message,
        ?Carbon $created_at
    ) {
        $this->id = $id;
        $this->userId = $user_id;
        $this->action = $action;
        $this->modelType = $model_type;
        $this->modelName = $model_name;
        $this->recordId = $record_id;
        $this->description = $description;
        $this->oldValues = $old_values;
        $this->newValues = $new_values;
        $this->ipAddress = $ip_address;
        $this->userAgent = $user_agent;
        $this->status = $status;
        $this->errorMessage = $error_message;
        $this->audit = new AuditMetadata(createdAt: $created_at);
    }

    public static function create(
        ?int $user_id,
        ?string $action,
        ?string $model_type,
        ?string $model_name,
        ?int $record_id,
        ?string $description,
        ?array $old_values,
        ?array $new_values,
        ?string $ip_address,
        ?string $user_agent,
        ?string $status,
        ?string $error_message
    ): self {
        return new self(
            0,
            $user_id,
            (string) $action,
            (string) $model_type,
            $model_name,
            (int) $record_id,
            $description,
            $old_values,
            $new_values,
            $ip_address,
            $user_agent,
            (string) $status,
            $error_message,
            null
        );
    }

    public static function update(
        int $id,
        ?int $user_id,
        ?string $action,
        ?string $model_type,
        ?string $model_name,
        ?int $record_id,
        ?string $description,
        ?array $old_values,
        ?array $new_values,
        ?string $ip_address,
        ?string $user_agent,
        ?string $status,
        ?string $error_message
    ): self {
        return new self(
            $id,
            $user_id,
            (string) $action,
            (string) $model_type,
            $model_name,
            (int) $record_id,
            $description,
            $old_values,
            $new_values,
            $ip_address,
            $user_agent,
            (string) $status,
            $error_message,
            null
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        return new self(
            id: (int) ($attributes['id'] ?? 0),
            user_id: self::parseNullableInt($attributes['user_id'] ?? null),
            action: (string) ($attributes['action'] ?? ''),
            model_type: (string) ($attributes['model_type'] ?? ''),
            model_name: self::normalizeNullableString($attributes['model_name'] ?? null),
            record_id: (int) ($attributes['record_id'] ?? 0),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            old_values: isset($attributes['old_values']) && is_array($attributes['old_values']) ? $attributes['old_values'] : null,
            new_values: isset($attributes['new_values']) && is_array($attributes['new_values']) ? $attributes['new_values'] : null,
            ip_address: self::normalizeNullableString($attributes['ip_address'] ?? null),
            user_agent: self::normalizeNullableString($attributes['user_agent'] ?? null),
            status: (string) ($attributes['status'] ?? ''),
            error_message: self::normalizeNullableString($attributes['error_message'] ?? null),
            created_at: self::parseNullableCarbon($attributes['created_at'] ?? null),
        );
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function getModelType(): string
    {
        return $this->modelType;
    }

    public function getModelName(): ?string
    {
        return $this->modelName;
    }

    public function getRecordId(): int
    {
        return $this->recordId;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getOldValues(): ?array
    {
        return $this->oldValues;
    }

    public function getNewValues(): ?array
    {
        return $this->newValues;
    }

    public function getIpAddress(): ?string
    {
        return $this->ipAddress;
    }

    public function getUserAgent(): ?string
    {
        return $this->userAgent;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->audit->getCreatedAt();
    }
}
