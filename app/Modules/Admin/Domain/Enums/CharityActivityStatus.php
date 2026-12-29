<?php

namespace App\Modules\Admin\Domain\Enums;

enum CharityActivityStatus: string
{
    case PLANNED = 'planned';
    case ONGOING = 'ongoing';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function label(?string $locale = null): string
    {
        return (string) trans('admin.charityActivity.statuses.'.$this->value, [], $locale);
    }

    public function badge(): string
    {
        return match ($this) {
            self::ONGOING => 'info',
            self::COMPLETED => 'success',
            self::PLANNED => 'warning',
            self::CANCELLED => 'secondary',
        };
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
