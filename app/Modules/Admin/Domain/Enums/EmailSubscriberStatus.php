<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Enums;

enum EmailSubscriberStatus: string
{
    case ACTIVE = 'active';
    case VERIFIED = 'verified';
    case UNSUBSCRIBED = 'unsubscribed';
    case PENDING = 'pending';

    public function label(?string $locale = null): string
    {
        $key = 'admin.emailSubscriber.statuses.'.$this->value;
        $translated = __($key, [], $locale);

        if (is_string($translated) && $translated !== $key) {
            return $translated;
        }

        return match ($this) {
            self::ACTIVE => 'Đang hoạt động',
            self::VERIFIED => 'Đã xác thực',
            self::UNSUBSCRIBED => 'Đã hủy đăng ký',
            self::PENDING => 'Chờ xác nhận',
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
