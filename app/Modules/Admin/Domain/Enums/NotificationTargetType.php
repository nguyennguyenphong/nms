<?php

namespace App\Modules\Admin\Domain\Enums;

enum NotificationTargetType: string
{
    case NONE = 'none';
    case ALL_SUBSCRIBERS = 'all_subscribers';
    case ALL_BUDDHISTS = 'all_buddhists';
    case ALL_EVENT_SUBSCRIBERS = 'all_event_subscribers';
    case ALL_ADMINS = 'all_admins';
    case SEGMENT = 'segment';
}
