<?php

namespace App\Modules\Admin\Presentation\ViewModels\TempleNotificationTemplate;

use JsonSerializable;

class TempleNotificationTemplateViewModel implements JsonSerializable
{
    public readonly string $channel_label;

    public readonly string $status_label;

    public readonly string $status_badge;

    public readonly string $created_at_formatted;

    public readonly string $updated_at_formatted;

    public function __construct(
        public readonly ?int $id,
        public readonly ?string $code,
        public readonly ?string $name,
        public readonly ?string $description,
        public readonly ?string $channel,
        public readonly ?string $subject,
        public readonly ?string $email_content,
        public readonly ?string $sms_content,
        public readonly ?string $push_content,
        public readonly ?string $in_app_content,
        public readonly ?array $variables,
        public readonly ?int $is_active,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $created_code,
        public readonly ?string $updated_name,
        public readonly ?string $updated_code,
        public readonly ?string $slug = null
    ) {
        $this->channel_label = match ($this->channel) {
            'email' => 'Email',
            'sms' => 'SMS',
            'push' => 'Push',
            'in_app' => 'In-app',
            'website' => 'Website',
            default => 'Tất cả kênh',
        };
        $this->status_label = $this->is_active ? 'Đang hoạt động' : 'Tạm ngưng';
        $this->status_badge = $this->is_active ? 'success' : 'secondary';
        $this->created_at_formatted = format_datetime($this->created_at);
        $this->updated_at_formatted = format_datetime($this->updated_at);
    }

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            code: $entity->getCode(),
            name: $entity->getName(),
            description: $entity->getDescription(),
            channel: $entity->getChannel(),
            subject: $entity->getSubject(),
            email_content: $entity->getEmailContent(),
            sms_content: $entity->getSmsContent(),
            push_content: $entity->getPushContent(),
            in_app_content: $entity->getInAppContent(),
            variables: $entity->getVariables(),
            is_active: $entity->getIsActive(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            created_code: $entity->getCreatedCode(),
            updated_name: $entity->getUpdatedName(),
            updated_code: $entity->getUpdatedCode(),
            slug: $entity->getSlug()
        );
    }

    /**
     * Magic getter for dynamic attributes.
     */
    public function __get(string $name): mixed
    {
        return match ($name) {
            'detail_url' => $this->code ? route('admin.temple-notification-template.detail', $this->code) : '',
            'delete_url' => $this->code ? route('admin.temple-notification-template.delete', $this->code) : '',
            default => null,
        };
    }

    /**
     * Check if dynamic attribute exists.
     */
    public function __isset(string $name): bool
    {
        return in_array($name, ['detail_url', 'delete_url'], true) || property_exists($this, $name);
    }

    /**
     * Serialize the template for table responses and Blade rendering.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_merge(get_object_vars($this), [
            'detail_url' => $this->code ? route('admin.temple-notification-template.detail', $this->code) : '',
            'delete_url' => $this->code ? route('admin.temple-notification-template.delete', $this->code) : '',
        ]);
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
