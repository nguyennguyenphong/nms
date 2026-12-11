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
        $key = 'admin.donation.statusOptions.'.$this->value;
        $translated = __($key, [], $locale);

        if (is_string($translated) && $translated !== $key) {
            return $translated;
        }

        return $this->defaultLabel();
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

    private function defaultLabel(): string
    {
        return match ($this) {
            self::PENDING => 'Chờ đối soát',
            self::CONFIRMED => 'Đã xác nhận',
            self::FAILED => 'Thất bại',
            self::REFUNDED => 'Đã hoàn lại',
            self::CANCELLED => 'Đã hủy',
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
