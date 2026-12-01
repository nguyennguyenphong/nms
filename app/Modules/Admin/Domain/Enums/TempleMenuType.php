<?php

namespace App\Modules\Admin\Domain\Enums;

enum TempleMenuType: string
{
    case CATEGORY = 'category';
    case POST = 'post';
    case PAGE = 'page';
    case CUSTOM = 'custom';
}
