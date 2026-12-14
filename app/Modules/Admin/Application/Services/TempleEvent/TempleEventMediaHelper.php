<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleEvent;

use App\Models\TempleEvent as TempleEventModel;
use App\Modules\Admin\Application\Services\Media\AbstractContentMediaHelper;

class TempleEventMediaHelper extends AbstractContentMediaHelper
{
    /**
     * @var array{slug: string, name: string, path: string, description: string}
     */
    private const MEDIA_FOLDER_CONFIG = [
        'slug' => 'su-kien-chua',
        'name' => 'Sự kiện chùa',
        'path' => 'temple-events',
        'description' => 'Thư mục chứa media của sự kiện chùa',
    ];

    protected function modelClass(): string
    {
        return TempleEventModel::class;
    }

    protected function uploadContext(): string
    {
        return 'temple-events';
    }

    /**
     * @return array{slug: string, name: string, path: string, description: string}
     */
    protected function folderConfig(): array
    {
        return self::MEDIA_FOLDER_CONFIG;
    }
}
