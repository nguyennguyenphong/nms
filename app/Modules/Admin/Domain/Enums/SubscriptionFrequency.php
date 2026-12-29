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
        return (string) trans('admin.templeNotificationCampaign.subscriptionFrequencies.'.$this->value, [], $locale);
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
