<?php

namespace App\Modules\Admin\Domain\Enums;

enum ExportTemplateType: string
{
    case REFUGE_CERTIFICATE = 'refuge_certificate';
    case DONATION_RECEIPT = 'donation_receipt';
    case MEMBER_CARD = 'member_card';
    case OTHER = 'other';
}
