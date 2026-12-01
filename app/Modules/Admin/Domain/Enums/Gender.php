<?php

namespace App\Modules\Admin\Domain\Enums;

enum Gender: string
{
    case MALE = 'male';
    case FEMALE = 'female';
    case OTHER = 'other';

    public function label(): string
    {
        return match ($this) {
            self::MALE      => 'Tăng',
            self::FEMALE    => 'Ni',
            self::OTHER     => 'Khác',
        };
    }

    public static function options(): array
    {
        return array_map(
            fn (self $gender) => [
                'value' => $gender->value,
                'label' => $gender->label(),
            ],
            self::cases()
        );
    }
}
