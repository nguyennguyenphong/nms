<?php

namespace App\Modules\Admin\Domain\Enums;

enum NotificationMethod: string
{
    case NONE = 'none';
    case EMAIL = 'email';
    case SMS = 'sms';
    case PUSH = 'push';
}
