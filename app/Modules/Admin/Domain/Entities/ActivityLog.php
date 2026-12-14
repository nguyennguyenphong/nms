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
        ?int $userId,
        string $action,
        string $modelType,
        ?string $modelName,
        int $recordId,
        ?string $description,
        ?array $oldValues,
        ?array $newValues,
        ?string $ipAddress,
        ?string $userAgent,
        string $status,
        ?string $errorMessage,
        ?Carbon $createdAt
    ) {
        $this->id = $id;
        $this->userId = $userId;
        $this->action = $action;
        $this->modelType = $modelType;
        $this->modelName = $modelName;
        $this->recordId = $recordId;
        $this->description = $description;
        $this->oldValues = $oldValues;
        $this->newValues = $newValues;
        $this->ipAddress = $ipAddress;
        $this->userAgent = $userAgent;
        $this->status = $status;
        $this->errorMessage = $errorMessage;
        $this->audit = new AuditMetadata(createdAt: $createdAt);
    }

    public static function create(
        ?int $userId,
        ?string $action,
        ?string $modelType,
        ?string $modelName,
        ?int $recordId,
        ?string $description,
        ?array $oldValues,
        ?array $newValues,
        ?string $ipAddress,
        ?string $userAgent,
        ?string $status,
        ?string $errorMessage
    ): self {
        return new self(
            0,
            $userId,
            (string) $action,
            (string) $modelType,
            $modelName,
            (int) $recordId,
            $description,
            $oldValues,
            $newValues,
            $ipAddress,
            $userAgent,
            (string) $status,
            $errorMessage,
            null
        );
    }

    public static function update(
        int $id,
        ?int $userId,
        ?string $action,
        ?string $modelType,
        ?string $modelName,
        ?int $recordId,
        ?string $description,
        ?array $oldValues,
        ?array $newValues,
        ?string $ipAddress,
        ?string $userAgent,
        ?string $status,
        ?string $errorMessage
    ): self {
        return new self(
            $id,
            $userId,
            (string) $action,
            (string) $modelType,
            $modelName,
            (int) $recordId,
            $description,
            $oldValues,
            $newValues,
            $ipAddress,
            $userAgent,
            (string) $status,
            $errorMessage,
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
            userId: self::parseNullableInt($attributes['user_id'] ?? null),
            action: (string) ($attributes['action'] ?? ''),
            modelType: (string) ($attributes['model_type'] ?? ''),
            modelName: self::normalizeNullableString($attributes['model_name'] ?? null),
            recordId: (int) ($attributes['record_id'] ?? 0),
            description: self::normalizeNullableString($attributes['description'] ?? null),
            oldValues: isset($attributes['old_values']) && is_array($attributes['old_values']) ? $attributes['old_values'] : null,
            newValues: isset($attributes['new_values']) && is_array($attributes['new_values']) ? $attributes['new_values'] : null,
            ipAddress: self::normalizeNullableString($attributes['ip_address'] ?? null),
            userAgent: self::normalizeNullableString($attributes['user_agent'] ?? null),
            status: (string) ($attributes['status'] ?? ''),
            errorMessage: self::normalizeNullableString($attributes['error_message'] ?? null),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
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
