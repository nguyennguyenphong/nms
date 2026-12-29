<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Enums;

enum SubscriptionType: string
{
    case ALL = 'all';
    case NOTIFICATIONS = 'notifications';
    case EVENTS = 'events';
    case NEWS = 'news';
    case DHARMA = 'dharma';
    case CHARITY = 'charity';
    case WEEKLY = 'weekly';

    public function label(?string $locale = null): string
    {
        return (string) trans('admin.templeNotificationCampaign.subscriptionTypes.'.$this->value, [], $locale);
    }

    /**
     * Content-specific subscription types (excluding aggregate options).
     *
     * @return list<self>
     */
    public static function contentCases(): array
    {
        return [
            self::NOTIFICATIONS,
            self::EVENTS,
            self::NEWS,
            self::DHARMA,
            self::CHARITY,
        ];
    }

    /**
     * @return list<string>
     */
    public static function contentValues(): array
    {
        return array_map(
            static fn (self $type): string => $type->value,
            self::contentCases()
        );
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

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function toContentSelectOptions(): array
    {
        return array_map(
            static fn (self $type): array => [
                'value' => $type->value,
                'label' => $type->label(),
            ],
            self::contentCases()
        );
    }
}
