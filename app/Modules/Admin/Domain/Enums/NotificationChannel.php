<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Enums;

enum NotificationChannel: string
{
    case WEBSITE = 'website';
    case EMAIL = 'email';
    case SMS = 'sms';
    case PUSH = 'push';
    case IN_APP = 'in_app';
    case ALL = 'all';

    public function label(?string $locale = null): string
    {
        $key = 'admin.templeNotificationCampaign.channels.'.$this->value;
        $translated = __($key, [], $locale);

        if (is_string($translated) && $translated !== $key) {
            return $translated;
        }

        return match ($this) {
            self::WEBSITE => 'Website',
            self::EMAIL => 'Email',
            self::SMS => 'SMS',
            self::PUSH => 'Push Notification',
            self::IN_APP => 'Trong ứng dụng',
            self::ALL => 'Tất cả kênh',
        };
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function toSelectOptions(): array
    {
        return array_map(
            static fn (self $channel): array => [
                'value' => $channel->value,
                'label' => $channel->label(),
            ],
            self::cases()
        );
    }
}
