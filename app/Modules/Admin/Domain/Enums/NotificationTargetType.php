<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Enums;

enum NotificationTargetType: string
{
    case NONE = 'none';
    case ALL_SUBSCRIBERS = 'all_subscribers';
    case ALL_BUDDHISTS = 'all_buddhists';
    case ALL_EVENT_SUBSCRIBERS = 'all_event_subscribers';
    case ALL_ADMINS = 'all_admins';
    case SEGMENT = 'segment';

    public function label(?string $locale = null): string
    {
        $key = 'admin.templeNotificationCampaign.targetTypes.'.$this->value;
        $translated = __($key, [], $locale);

        if (is_string($translated) && $translated !== $key) {
            return $translated;
        }

        return match ($this) {
            self::NONE => 'Không gửi',
            self::ALL_SUBSCRIBERS => 'Tất cả người đăng ký nhận tin',
            self::ALL_BUDDHISTS => 'Tất cả Phật tử',
            self::ALL_EVENT_SUBSCRIBERS => 'Người đăng ký sự kiện',
            self::ALL_ADMINS => 'Tất cả quản trị viên',
            self::SEGMENT => 'Phân đoạn tùy chỉnh',
        };
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function toSelectOptions(): array
    {
        return array_map(
            static fn (self $type): array => [
                'value' => $type->value,
                'label' => $type->label(),
            ],
            self::cases()
        );
    }
}
