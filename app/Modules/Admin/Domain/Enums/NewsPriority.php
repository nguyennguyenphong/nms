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
        $key = 'admin.templeNews.priorities.'.$this->value;
        $translated = __($key, [], $locale);

        if (is_string($translated) && $translated !== $key) {
            return $translated;
        }

        return match ($this) {
            self::LOW => 'Thấp',
            self::NORMAL => 'Bình thường',
            self::HIGH => 'Nổi bật / Khẩn',
        };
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
