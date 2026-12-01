<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class ActivityLog
{
    private ?int $id;

    private ?string $code;

    private ?int $user_id;

    private ?string $action;

    private ?string $model_type;

    private ?string $model_name;

    private ?int $record_id;

    private ?string $description;

    private ?array $old_values;

    private ?array $new_values;

    private ?string $ip_address;

    private ?string $user_agent;

    private ?string $status;

    private ?string $error_message;

    private ?Carbon $created_at;

    public function __construct(
        ?int $id,
        ?string $code,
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
        ?string $error_message,
        ?Carbon $created_at
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->user_id = $user_id;
        $this->action = $action;
        $this->model_type = $model_type;
        $this->model_name = $model_name;
        $this->record_id = $record_id;
        $this->description = $description;
        $this->old_values = $old_values;
        $this->new_values = $new_values;
        $this->ip_address = $ip_address;
        $this->user_agent = $user_agent;
        $this->status = $status;
        $this->error_message = $error_message;
        $this->created_at = $created_at;
    }

    public static function create(
        ?string $code,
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
            $code,
            $user_id,
            $action,
            $model_type,
            $model_name,
            $record_id,
            $description,
            $old_values,
            $new_values,
            $ip_address,
            $user_agent,
            $status,
            $error_message,
            null
        );
    }

    public static function update(
        ?int $id,
        ?string $code,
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
            $code,
            $user_id,
            $action,
            $model_type,
            $model_name,
            $record_id,
            $description,
            $old_values,
            $new_values,
            $ip_address,
            $user_agent,
            $status,
            $error_message,
            null
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function getAction(): ?string
    {
        return $this->action;
    }

    public function getModelType(): ?string
    {
        return $this->model_type;
    }

    public function getModelName(): ?string
    {
        return $this->model_name;
    }

    public function getRecordId(): ?int
    {
        return $this->record_id;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getOldValues(): ?array
    {
        return $this->old_values;
    }

    public function getNewValues(): ?array
    {
        return $this->new_values;
    }

    public function getIpAddress(): ?string
    {
        return $this->ip_address;
    }

    public function getUserAgent(): ?string
    {
        return $this->user_agent;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getErrorMessage(): ?string
    {
        return $this->error_message;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }
}
