<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Infrastructure\Persistence\Repositories\Concerns\AbstractCategoryQueryHelper;
use Illuminate\Database\Eloquent\Builder;

class TempleGalleryQueryHelper extends AbstractCategoryQueryHelper
{
    private const ALLOWED_SORTS = [
        'id',
        'gallery_category_id',
        'title',
        'slug',
        'status',
        'event_date',
        'location',
        'photographer',
        'is_featured',
        'display_order',
        'view_count',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];

    protected function nameColumn(): string
    {
        return 'title';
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
        if (! empty($filters['category_id'])) {
            $query->where('gallery_category_id', (int) $filters['category_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', (string) $filters['status']);
        }

        if (! empty($filters['search'])) {
            $rawSearch = trim((string) $filters['search']);
            $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
            $search = '%'.$escapedSearch.'%';

            $query->where(function (Builder $q) use ($search, $rawSearch): void {
                if (is_numeric($rawSearch)) {
                    $q->where('id', (int) $rawSearch);
                }

                $q->orWhereLike('title', $search, caseSensitive: false)
                    ->orWhereLike('slug', $search, caseSensitive: false)
                    ->orWhereLike('description', $search, caseSensitive: false)
                    ->orWhereLike('location', $search, caseSensitive: false)
                    ->orWhereLike('photographer', $search, caseSensitive: false)
                    ->orWhereHas('category', function (Builder $catQuery) use ($search): void {
                        $catQuery->whereLike('gallery_category_name', $search, caseSensitive: false);
                    });
            });
        }
    }
}
