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
        return (string) trans('admin.templeNotificationCampaign.targetTypes.'.$this->value, [], $locale);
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
