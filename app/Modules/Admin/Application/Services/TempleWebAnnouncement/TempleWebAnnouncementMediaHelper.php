<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleWebAnnouncement;

use App\Models\TempleWebAnnouncement;
use App\Modules\Admin\Application\Services\Media\AbstractContentMediaHelper;

class TempleWebAnnouncementMediaHelper extends AbstractContentMediaHelper
{
    /**
     * @var array{slug: string, name: string, path: string, description: string}
     */
    private const MEDIA_FOLDER_CONFIG = [
        'slug' => 'thong-bao-chua',
        'name' => 'Thông báo chùa',
        'path' => 'temple-web-announcements',
        'description' => 'Thư mục chứa media của thông báo website và hệ thống',
    ];

    protected function modelClass(): string
    {
        return TempleWebAnnouncement::class;
    }

    protected function uploadContext(): string
    {
        return 'temple-web-announcements';
    }

    /**
     * @return array{slug: string, name: string, path: string, description: string}
     */
    protected function folderConfig(): array
    {
        return self::MEDIA_FOLDER_CONFIG;
    }
}
