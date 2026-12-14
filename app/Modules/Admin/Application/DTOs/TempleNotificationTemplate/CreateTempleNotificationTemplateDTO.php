<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\TempleNotificationTemplate;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/**
 * Data transfer object for creating a TempleNotificationTemplate.
 */
class CreateTempleNotificationTemplateDTO extends BaseDTO
{
    /**
     * @param  array<string, mixed>|null  $variables
     */
    public function __construct(
        public readonly string $name,
        public readonly ?string $slug,
        public readonly ?string $description,
        public readonly string $channel,
        public readonly ?string $subject,
        public readonly ?string $emailContent,
        public readonly ?string $smsContent,
        public readonly ?string $pushContent,
        public readonly ?string $inAppContent,
        public readonly ?array $variables,
        public readonly bool $isActive,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
    ) {}

    /**
     * Create a template DTO from validated request data.
     *
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data, ?int $userId): self
    {
        return new self(
            name: (string) $data['name'],
            slug: self::normalizeNullableString($data['slug'] ?? null),
            description: $data['description'] ?? null,
            channel: (string) $data['channel'],
            subject: $data['subject'] ?? null,
            emailContent: $data['email_content'] ?? null,
            smsContent: $data['sms_content'] ?? null,
            pushContent: $data['push_content'] ?? null,
            inAppContent: $data['in_app_content'] ?? null,
            variables: $data['variables'] ?? null,
            isActive: self::parseBool($data['is_active'] ?? null),
            createdBy: $userId,
            updatedBy: $userId,
        );
    }
}
