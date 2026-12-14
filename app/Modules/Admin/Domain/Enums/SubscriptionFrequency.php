<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Enums;

enum SubscriptionFrequency: string
{
    case DAILY = 'daily';
    case WEEKLY = 'weekly';
    case MONTHLY = 'monthly';

    public function label(?string $locale = null): string
    {
        $key = 'admin.templeNotificationCampaign.subscriptionFrequencies.'.$this->value;
        $translated = __($key, [], $locale);

        if (is_string($translated) && $translated !== $key) {
            return $translated;
        }

        return match ($this) {
            self::DAILY => 'Hàng ngày',
            self::WEEKLY => 'Hàng tuần',
            self::MONTHLY => 'Hàng tháng',
        };
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function toSelectOptions(): array
    {
        return array_map(
            static fn (self $freq): array => [
                'value' => $freq->value,
                'label' => $freq->label(),
            ],
            self::cases()
        );
    }
}
