<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Enums;

enum NotificationCampaignStatus: string
{
    case DRAFT = 'draft';
    case SCHEDULED = 'scheduled';
    case SENDING = 'sending';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function label(?string $locale = null): string
    {
        $key = 'admin.templeNotificationCampaign.statuses.'.$this->value;
        $translated = __($key, [], $locale);

        if (is_string($translated) && $translated !== $key) {
            return $translated;
        }

        return match ($this) {
            self::DRAFT => 'Bản nháp',
            self::SCHEDULED => 'Lên lịch',
            self::SENDING => 'Đang gửi',
            self::COMPLETED => 'Hoàn thành',
            self::CANCELLED => 'Đã hủy',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::SCHEDULED => 'info',
            self::SENDING => 'primary',
            self::COMPLETED => 'success',
            self::CANCELLED => 'secondary',
            self::DRAFT => 'warning',
        };
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function toSelectOptions(): array
    {
        return array_map(
            static fn (self $status): array => [
                'value' => $status->value,
                'label' => $status->label(),
            ],
            self::cases()
        );
    }
}
