<?php

namespace App\Modules\Admin\Domain\Enums;

enum DonationPaymentMethod: string
{
    case CASH = 'cash';
    case BANK_TRANSFER = 'bank_transfer';
    case MOMO = 'momo';
    case VNPAY = 'vnpay';
    case ZALOPAY = 'zalopay';
    case CARD = 'card';
    case IN_KIND = 'in_kind';
    case OTHER = 'other';

    public function isNonMonetary(): bool
    {
        return $this === self::IN_KIND || $this === self::OTHER;
    }

    public function label(?string $locale = null): string
    {
        $key = 'admin.donation.paymentMethodOptions.'.$this->value;
        $translated = __($key, [], $locale);

        if (is_string($translated) && $translated !== $key) {
            return $translated;
        }

        return $this->defaultLabel();
    }

    private function defaultLabel(): string
    {
        return match ($this) {
            self::CASH => 'Tiền mặt',
            self::BANK_TRANSFER => 'Chuyển khoản',
            self::MOMO => 'Ví MoMo',
            self::VNPAY => 'VNPay',
            self::ZALOPAY => 'ZaloPay',
            self::CARD => 'Thẻ thanh toán',
            self::IN_KIND => 'Hiện vật / Phẩm vật',
            self::OTHER => 'Khác',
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
