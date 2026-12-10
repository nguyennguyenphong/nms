<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Enums;

enum DisplayStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';

    public function label(?string $locale = null): string
    {
        $key = "admin.stats.{$this->value}";
        $translated = __($key, [], $locale);

        if (is_string($translated) && $translated !== $key) {
            return $translated;
        }

        return $this === self::ACTIVE ? 'Đang hoạt động' : 'Ngừng hoạt động';
    }

    public function isActive(): bool
    {
        return $this === self::ACTIVE;
    }

    public function isInactive(): bool
    {
        return $this === self::INACTIVE;
    }

    /**
     * List array of raw values: ['active', 'inactive']
     *
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * List array of key-value pairs for Blade/Form: ['active' => 'Kích hoạt', 'inactive' => 'Khóa']
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    /**
     * List array of objects for REST API / SPA Frontend: [['value' => 'active', 'label' => 'Kích hoạt'], ['value' => 'inactive', 'label' => 'Khóa']]
     *
     * @return array<int, array{value: string, label: string}>
     */
    public static function toSelectArray(): array
    {
        return array_map(
            fn (self $status): array => [
                'value' => $status->value,
                'label' => $status->label(),
            ],
            self::cases()
        );
    }
}
