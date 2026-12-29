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
        return (string) trans('admin.emailSubscriber.statuses.'.$this->value, [], $locale);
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
