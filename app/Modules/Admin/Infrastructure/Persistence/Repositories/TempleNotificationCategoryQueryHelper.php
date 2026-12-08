<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Infrastructure\Persistence\Repositories\Concerns\AbstractCategoryQueryHelper;
use Illuminate\Database\Eloquent\Builder;

class TempleNotificationCategoryQueryHelper extends AbstractCategoryQueryHelper
{
    private const ALLOWED_SORTS = [
        'id',
        'parent_id',
        'notification_category_name',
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
        return 'notification_category_name';
    }

    /**
     * @return list<string>
     */
    protected function allowedSorts(): array
    {
        return self::ALLOWED_SORTS;
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function applyFilters(Builder $query, array $filters): void
    {
        if (isset($filters['is_active']) && $filters['is_active'] !== '' && $filters['is_active'] !== null) {
            $query->where('is_active', filter_var($filters['is_active'], FILTER_VALIDATE_BOOLEAN));
        }

        if (isset($filters['parent_id']) && $filters['parent_id'] !== '' && $filters['parent_id'] !== null) {
            if ($filters['parent_id'] === 'root') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', (int) $filters['parent_id']);
            }
        }

        if (! empty($filters['search'])) {
            $this->applySearchFilter($query, (string) $filters['search']);
        }
    }
}
