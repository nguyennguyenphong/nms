<?php

namespace App\Modules\Admin\Domain\Enums;

enum NotificationScheduleType: string
{
    case IMMEDIATE = 'immediate';
    case SCHEDULED = 'scheduled';
    case RECURRING = 'recurring';
}
