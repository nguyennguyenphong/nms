<?php

namespace App\Modules\Admin\Domain\Enums;

enum NotificationCampaignStatus: string
{
    case DRAFT = 'draft';
    case SCHEDULED = 'scheduled';
    case SENDING = 'sending';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
}
