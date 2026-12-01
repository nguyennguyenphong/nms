<?php

namespace App\Modules\Admin\Domain\Enums;

enum NotificationChannel: string
{
    case WEBSITE = 'website';
    case EMAIL = 'email';
    case SMS = 'sms';
    case PUSH = 'push';
    case IN_APP = 'in_app';
    case ALL = 'all';
}
