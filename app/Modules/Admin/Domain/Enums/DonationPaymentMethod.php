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
}
