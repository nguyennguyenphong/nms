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
        return (string) trans('admin.donation.paymentMethodOptions.'.$this->value, [], $locale);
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
