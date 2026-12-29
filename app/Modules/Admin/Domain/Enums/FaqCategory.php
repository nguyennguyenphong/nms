<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Enums;

enum FaqCategory: string
{
    case General = 'general';
    case Visiting = 'visiting';
    case Retreat = 'retreat';
    case Refuge = 'refuge';
    case Dharma = 'dharma';
    case Volunteer = 'volunteer';
    case Donation = 'donation';
    case Memorial = 'memorial';
    case Other = 'other';

    public function label(?string $locale = null): string
    {
        return (string) trans('admin.faqs.categories.'.$this->value, [], $locale);
    }


    /**
     * @return array{value: string, label: string}
     */
    public function toOption(): array
    {
        return [
            'value' => $this->value,
            'label' => $this->label(),
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function toSelectOptions(): array
    {
        return array_map(
            static fn (self $case): array => $case->toOption(),
            self::cases(),
        );
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
