<?php

namespace App\Modules\Admin\Application\DTOs\TempleNotificationTemplate;

class CreateTempleNotificationTemplateDTO
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly string $channel,
        public readonly ?string $subject,
        public readonly ?string $email_content,
        public readonly ?string $sms_content,
        public readonly ?string $push_content,
        public readonly ?string $in_app_content,
        public readonly ?array $variables,
        public readonly bool $is_active,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
    ) {}

    /**
     * Create a template DTO from validated request data.
     *
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data, ?int $userId): self
    {
        return new self(
            name: $data['name'],
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? trim((string) $data['slug']) : null,
            description: $data['description'] ?? null,
            channel: $data['channel'],
            subject: $data['subject'] ?? null,
            email_content: $data['email_content'] ?? null,
            sms_content: $data['sms_content'] ?? null,
            push_content: $data['push_content'] ?? null,
            in_app_content: $data['in_app_content'] ?? null,
            variables: $data['variables'] ?? null,
            is_active: (bool) $data['is_active'],
            created_by: $userId,
            updated_by: $userId,
        );
    }
}
