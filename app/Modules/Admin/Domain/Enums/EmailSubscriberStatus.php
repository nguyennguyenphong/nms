<?php

namespace App\Modules\Admin\Domain\Enums;

enum EmailSubscriberStatus: string
{
    case ACTIVE = 'active';
    case VERIFIED = 'verified';
    case UNSUBSCRIBED = 'unsubscribed';
    case PENDING = 'pending';
}
