<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\TempleNews;

use App\Models\TempleNews as TempleNewsModel;
use App\Modules\Admin\Application\Services\Media\AbstractContentMediaHelper;

class TempleNewsMediaHelper extends AbstractContentMediaHelper
{
    /**
     * @var array{slug: string, name: string, path: string, description: string}
     */
    private const MEDIA_FOLDER_CONFIG = [
        'slug' => 'tin-tuc-chua',
        'name' => 'Tin tức chùa',
        'path' => 'temple-news',
        'description' => 'Thư mục chứa media của tin tức chùa',
    ];

    protected function modelClass(): string
    {
        return TempleNewsModel::class;
    }

    protected function uploadContext(): string
    {
        return 'temple-news';
    }

    /**
     * @return array{slug: string, name: string, path: string, description: string}
     */
    protected function folderConfig(): array
    {
        return self::MEDIA_FOLDER_CONFIG;
    }
}
