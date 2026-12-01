<?php

namespace App\Modules\Admin\Domain\Enums;

enum DisplayStatus: string
{
    case HIDDEN = 'hidden';
    case VISIBLE = 'visible';

    public function label(): string
    {
        return match ($this) {
            self::HIDDEN => 'Ẩn',
            self::VISIBLE => 'Hiển thị',
        };
    }

    public function isVisible(): bool
    {
        return $this === self::VISIBLE;
    }

    public function isHidden(): bool
    {
        return $this === self::HIDDEN;
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::HIDDEN => 'secondary',
            self::VISIBLE => 'success',
        };
    }

    public static function options(): array
    {
        return array_column(
            array_map(
                fn (self $status) => [
                    'value' => $status->value,
                    'label' => $status->label(),
                ],
                self::cases()
            ),
            'label',
            'value'
        );
    }
}
