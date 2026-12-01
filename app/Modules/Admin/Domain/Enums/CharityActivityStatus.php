<?php

namespace App\Modules\Admin\Domain\Enums;

enum CharityActivityStatus: string
{
    case PLANNED = 'planned';
    case ONGOING = 'ongoing';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
}
