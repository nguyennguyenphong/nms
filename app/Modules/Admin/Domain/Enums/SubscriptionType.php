<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Enums;

enum SubscriptionType: string
{
    case ALL = 'all';
    case EVENTS = 'events';
    case WEEKLY = 'weekly';

    public function label(?string $locale = null): string
    {
        $key = 'admin.templeNotificationCampaign.subscriptionTypes.'.$this->value;
        $translated = __($key, [], $locale);

        if (is_string($translated) && $translated !== $key) {
            return $translated;
        }

        return match ($this) {
            self::ALL => 'Tất cả thông báo',
            self::EVENTS => 'Sự kiện',
            self::WEEKLY => 'Bản tin hàng tuần',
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
