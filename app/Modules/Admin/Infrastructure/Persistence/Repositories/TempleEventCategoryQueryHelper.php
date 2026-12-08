<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Infrastructure\Persistence\Repositories\Concerns\AbstractCategoryQueryHelper;

class TempleEventCategoryQueryHelper extends AbstractCategoryQueryHelper
{
    private const ALLOWED_SORTS = [
        'id',
        'event_category_name',
        'slug',
        'display_order',
        'is_active',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];

    protected function nameColumn(): string
    {
        return 'event_category_name';
    }

    /**
     * @return list<string>
     */
    protected function allowedSorts(): array
    {
        return self::ALLOWED_SORTS;
    }
}
