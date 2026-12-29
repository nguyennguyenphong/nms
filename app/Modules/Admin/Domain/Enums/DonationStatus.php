<?php

namespace App\Modules\Admin\Domain\Enums;

enum DonationStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case FAILED = 'failed';
    case REFUNDED = 'refunded';
    case CANCELLED = 'cancelled';

    public function label(?string $locale = null): string
    {
        return (string) trans('admin.donation.statusOptions.'.$this->value, [], $locale);
    }

    public function badge(): string
    {
        return match ($this) {
            self::CONFIRMED => 'success',
            self::FAILED => 'danger',
            self::REFUNDED, self::CANCELLED => 'secondary',
            self::PENDING => 'warning',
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
