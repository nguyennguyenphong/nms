<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Enums;

enum NewsPriority: int
{
    case LOW = 0;
    case NORMAL = 1;
    case HIGH = 2;

    public function label(?string $locale = null): string
    {
        return (string) trans('admin.templeNews.priorities.'.$this->value, [], $locale);
    }

    public function badge(): string
    {
        return match ($this) {
            self::HIGH => 'danger',
            self::NORMAL => 'primary',
            self::LOW => 'secondary',
        };
    }

    /**
     * @return array{value: string, label: string}
     */
    public function toOption(): array
    {
        return [
            'value' => (string) $this->value,
            'label' => $this->label(),
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function toSelectOptions(): array
    {
        return array_map(
            static fn (self $priority): array => $priority->toOption(),
            self::cases()
        );
    }
}
