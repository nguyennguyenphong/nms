<?php

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;

class TempleNotificationTemplate
{
    private ?int $id;

    private ?string $code;

    private ?string $name;

    private ?string $description;

    private ?string $channel;

    private ?string $subject;

    private ?string $email_content;

    private ?string $sms_content;

    private ?string $push_content;

    private ?string $in_app_content;

    private ?array $variables;

    private ?int $is_active;

    private ?Carbon $deleted_at;

    private ?Carbon $created_at;

    private ?Carbon $updated_at;

    private ?int $created_by;

    private ?int $updated_by;

    private ?string $created_name;

    private ?string $created_code;

    private ?string $updated_name;

    private ?string $updated_code;

    private ?string $slug;

    public function __construct(
        ?int $id,
        ?string $code,
        ?string $name,
        ?string $description,
        ?string $channel,
        ?string $subject,
        ?string $email_content,
        ?string $sms_content,
        ?string $push_content,
        ?string $in_app_content,
        ?array $variables,
        ?int $is_active,
        ?Carbon $deleted_at,
        ?Carbon $created_at,
        ?Carbon $updated_at,
        ?int $created_by,
        ?int $updated_by,
        ?string $created_name = null,
        ?string $created_code = null,
        ?string $updated_name = null,
        ?string $updated_code = null,
        ?string $slug = null
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->name = $name;
        $this->description = $description;
        $this->channel = $channel;
        $this->subject = $subject;
        $this->email_content = $email_content;
        $this->sms_content = $sms_content;
        $this->push_content = $push_content;
        $this->in_app_content = $in_app_content;
        $this->variables = $variables;
        $this->is_active = $is_active;
        $this->deleted_at = $deleted_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->created_by = $created_by;
        $this->updated_by = $updated_by;
        $this->created_name = $created_name;
        $this->created_code = $created_code;
        $this->updated_name = $updated_name;
        $this->updated_code = $updated_code;
        $this->slug = $slug;
    }

    public static function create(
        ?string $code,
        ?string $name,
        ?string $description,
        ?string $channel,
        ?string $subject,
        ?string $email_content,
        ?string $sms_content,
        ?string $push_content,
        ?string $in_app_content,
        ?array $variables,
        ?int $is_active,
        ?int $created_by,
        ?int $updated_by,
        ?string $slug = null
    ): self {
        return new self(
            0,
            $code,
            $name,
            $description,
            $channel,
            $subject,
            $email_content,
            $sms_content,
            $push_content,
            $in_app_content,
            $variables,
            $is_active,
            null,
            null,
            null,
            $created_by,
            $updated_by,
            slug: $slug
        );
    }

    public static function update(
        ?int $id,
        ?string $code,
        ?string $name,
        ?string $description,
        ?string $channel,
        ?string $subject,
        ?string $email_content,
        ?string $sms_content,
        ?string $push_content,
        ?string $in_app_content,
        ?array $variables,
        ?int $is_active,
        ?int $updated_by,
        ?string $slug = null
    ): self {
        return new self(
            $id,
            $code,
            $name,
            $description,
            $channel,
            $subject,
            $email_content,
            $sms_content,
            $push_content,
            $in_app_content,
            $variables,
            $is_active,
            null,
            null,
            null,
            null,
            $updated_by,
            slug: $slug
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

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getChannel(): ?string
    {
        return $this->channel;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function getEmailContent(): ?string
    {
        return $this->email_content;
    }

    public function getSmsContent(): ?string
    {
        return $this->sms_content;
    }

    public function getPushContent(): ?string
    {
        return $this->push_content;
    }

    public function getInAppContent(): ?string
    {
        return $this->in_app_content;
    }

    public function getVariables(): ?array
    {
        return $this->variables;
    }

    public function getIsActive(): ?int
    {
        return $this->is_active;
    }

    public function getDeletedAt(): ?Carbon
    {
        return $this->deleted_at;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updated_at;
    }

    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updated_by;
    }

    public function getCreatedName(): ?string
    {
        return $this->created_name;
    }

    public function getCreatedCode(): ?string
    {
        return $this->created_code;
    }

    public function getUpdatedName(): ?string
    {
        return $this->updated_name;
    }

    public function getUpdatedCode(): ?string
    {
        return $this->updated_code;
    }
}
