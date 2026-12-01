<?php

namespace App\Modules\Admin\Domain\Enums;

enum TempleMenuGuard: string
{
    case WEB = 'web';
    case ADMIN = 'admin';
    case API = 'api';
}
