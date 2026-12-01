<?php

namespace App\Modules\Admin\Domain\Enums;

enum MonasticStatus: string {
    case ACTIVE = 'active';
    case DECEASED = 'deceased';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE    => 'Còn tại thế',
            self::DECEASED  => 'Đã viên tịch',
        };
    }

    public function options(): array {
        return array_map(
            fn (self $monasticStatus) => [
                'value' => $monasticStatus->value,
                'label' => $monasticStatus->label(),
            ],
            self::cases()
        );
    }
}
