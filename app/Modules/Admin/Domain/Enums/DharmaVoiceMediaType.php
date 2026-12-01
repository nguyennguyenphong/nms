<?php

namespace App\Modules\Admin\Domain\Enums;

enum DharmaVoiceMediaType: string
{
    case VIDEO = 'video';
    case AUDIO = 'audio';
    case TEXT = 'text';
}
