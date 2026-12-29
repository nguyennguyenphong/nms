<?php

namespace App\Modules\Admin\Domain\Enums;

enum RetreatStatus: string
{
    case DRAFT = 'draft';
    case PUBLISHED = 'published';
    case ONGOING = 'ongoing';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function label(?string $locale = null): string
    {
        return (string) trans('admin.stats.'.$this->value, [], $locale);
    }

    public function badge(): string
    {
        return match ($this) {
            self::PUBLISHED => 'success',
            self::ONGOING => 'info',
            self::COMPLETED => 'secondary',
            self::CANCELLED => 'danger',
            self::DRAFT => 'warning',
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
}
