<?php

namespace App\Modules\Admin\Domain\Enums;

enum TempleEventType: string
{
    case FESTIVAL = 'festival';
    case CEREMONY = 'ceremony';
    case TEACHING = 'teaching';
    case RETREAT = 'retreat';
    case PILGRIMAGE = 'pilgrimage';
    case MEDITATION = 'meditation';
    case CHANTING = 'chanting';
    case OTHER = 'other';
}
