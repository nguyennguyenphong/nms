<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\TempleNotificationTemplate;

use App\Modules\Admin\Domain\Entities\TempleNotificationTemplate as TempleNotificationTemplateEntity;
use App\Modules\Admin\Domain\Enums\NotificationChannel;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class TempleNotificationTemplateViewModel extends BaseViewModel
{
    public readonly string $channelLabel;

    public readonly string $statusLabel;

    public readonly string $statusBadge;

    public readonly string $createdAtFormatted;

    public readonly string $updatedAtFormatted;

    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $description,
        public readonly string $channel,
        public readonly ?string $subject,
        public readonly ?string $emailContent,
        public readonly ?string $smsContent,
        public readonly ?string $pushContent,
        public readonly ?string $inAppContent,
        /** @var array<int|string, mixed>|null */
        public readonly ?array $variables,
        public readonly bool $isActive,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
        public readonly ?string $slug = null,
    ) {
        $this->channelLabel = NotificationChannel::tryFrom($this->channel)?->label() ?? match ($this->channel) {
            'email' => 'Email',
            'sms' => 'SMS',
            'push' => 'Push Notification',
            'in_app' => 'Trong ứng dụng',
            'website' => 'Website',
            default => 'Tất cả kênh',
        };
        $activeKey = 'admin.templeNotificationTemplate.statusActive';
        $inactiveKey = 'admin.templeNotificationTemplate.statusInactive';
        $activeTranslated = __($activeKey);
        $inactiveTranslated = __($inactiveKey);
        $this->statusLabel = $this->isActive
            ? (is_string($activeTranslated) && $activeTranslated !== $activeKey ? $activeTranslated : 'Đang hoạt động')
            : (is_string($inactiveTranslated) && $inactiveTranslated !== $inactiveKey ? $inactiveTranslated : 'Tạm ngưng');
        $this->statusBadge = $this->isActive ? 'success' : 'secondary';
        $this->createdAtFormatted = self::formatNullableDatetime($this->createdAt) ?? '';
        $this->updatedAtFormatted = self::formatNullableDatetime($this->updatedAt) ?? '';
    }

    public static function fromEntity(TempleNotificationTemplateEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            name: $entity->getName(),
            description: $entity->getDescription(),
            channel: $entity->getChannel(),
            subject: $entity->getSubject(),
            emailContent: $entity->getEmailContent(),
            smsContent: $entity->getSmsContent(),
            pushContent: $entity->getPushContent(),
            inAppContent: $entity->getInAppContent(),
            variables: $entity->getVariables(),
            isActive: $entity->getIsActive(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()->toDateTimeString(),
            updatedAt: $entity->getUpdatedAt()->toDateTimeString(),
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
            slug: $entity->getSlug(),
        );
    }

    /**
     * Magic getter for dynamic attributes.
     */
    public function __get(string $name): mixed
    {
        return match ($name) {
            'detail_url' => $this->id ? route('admin.temple-notification-template.detail', $this->id) : '',
            'delete_confirmation_url' => $this->id ? route('admin.temple-notification-template.confirmDelete', $this->id) : '',
            'delete_url' => $this->id ? route('admin.temple-notification-template.delete', $this->id) : '',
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
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'channel' => $this->channel,
            'subject' => $this->subject,
            'email_content' => $this->emailContent,
            'sms_content' => $this->smsContent,
            'push_content' => $this->pushContent,
            'in_app_content' => $this->inAppContent,
            'variables' => $this->variables,
            'is_active' => $this->isActive,
            'deleted_at' => $this->deletedAt,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
            'slug' => $this->slug,
            'channel_label' => $this->channelLabel,
            'status_label' => $this->statusLabel,
            'status_badge' => $this->statusBadge,
            'created_at_formatted' => $this->createdAtFormatted,
            'updated_at_formatted' => $this->updatedAtFormatted,
            'detail_url' => $this->id ? route('admin.temple-notification-template.detail', $this->id) : '',
            'delete_confirmation_url' => $this->id ? route('admin.temple-notification-template.confirmDelete', $this->id) : '',
            'delete_url' => $this->id ? route('admin.temple-notification-template.delete', $this->id) : '',
        ];
    }
}
