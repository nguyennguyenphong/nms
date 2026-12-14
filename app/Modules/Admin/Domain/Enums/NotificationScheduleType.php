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
        $key = 'admin.templeNotificationCampaign.scheduleTypes.'.$this->value;
        $translated = __($key, [], $locale);

        if (is_string($translated) && $translated !== $key) {
            return $translated;
        }

        return match ($this) {
            self::IMMEDIATE => 'Gửi ngay',
            self::SCHEDULED => 'Đặt lịch',
            self::RECURRING => 'Định kỳ hàng tháng',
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
