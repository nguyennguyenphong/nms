<?php

namespace App\Modules\Admin\Domain\Enums;

enum SubscriptionType: string
{
    case ALL = 'all';
    case EVENTS = 'events';
    case WEEKLY = 'weekly';
}
