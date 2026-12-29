<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Enums;

enum NotificationScheduleType: string
{
    case IMMEDIATE = 'immediate';
    case SCHEDULED = 'scheduled';
    case RECURRING = 'recurring';

    public function label(?string $locale = null): string
    {
        return (string) trans('admin.templeNotificationCampaign.scheduleTypes.'.$this->value, [], $locale);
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
