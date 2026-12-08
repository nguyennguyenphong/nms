<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class TempleNewsQueryHelper
{
    private const ALLOWED_SORTS = [
        'id',
        'category_id',
        'author_id',
        'title',
        'slug',
        'priority_level',
        'view_count',
        'share_count',
        'comment_count',
        'like_count',
        'status',
        'published_at',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by',
    ];

    /**
     * @param  array<string, mixed>  $filters
     */
    public function applyFilters(Builder $query, array $filters): void
    {
        if (! empty($filters['category_id'])) {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', (string) $filters['status']);
        }

        if (isset($filters['priority_level']) && $filters['priority_level'] !== '' && $filters['priority_level'] !== null) {
            $query->where('priority_level', (int) $filters['priority_level']);
        }

        if (! empty($filters['search'])) {
            $this->applySearchFilter($query, (string) $filters['search']);
        }
    }

    public function applySearchFilter(Builder $query, string $rawSearchInput): void
    {
        $rawSearch = trim($rawSearchInput);
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
        $search = '%'.$escapedSearch.'%';

        $query->where(function (Builder $q) use ($search, $rawSearch): void {
            if (is_numeric($rawSearch)) {
                $q->where('id', (int) $rawSearch);
            }

            $q->orWhereLike('title', $search, caseSensitive: false)
                ->orWhereLike('slug', $search, caseSensitive: false)
                ->orWhereLike('summary', $search, caseSensitive: false)
                ->orWhereLike('video_url', $search, caseSensitive: false)
                ->orWhereLike('status', $search, caseSensitive: false)
                ->orWhereLike('published_at', $search, caseSensitive: false)
                ->orWhereLike('created_at', $search, caseSensitive: false)
                ->orWhereLike('updated_at', $search, caseSensitive: false);

            $this->applyStatusKeywordFilter($q, $rawSearch);
            $this->applyPriorityKeywordFilter($q, $rawSearch);
            $this->applyCategoryRelationSearch($q, $search);
            $this->applyUserRelationSearch($q, 'author', $search, $rawSearch);
            $this->applyUserRelationSearch($q, 'creator', $search, $rawSearch);
            $this->applyUserRelationSearch($q, 'updater', $search, $rawSearch);
            $this->applyDateFilter($q, $rawSearch);
        });
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function applySorting(Builder $query, array $filters): void
    {
        $sortBy = (string) ($filters['sort_by'] ?? 'updated_at');
        $sortDir = ($filters['sort_dir'] ?? 'desc') === 'desc' ? 'desc' : 'asc';

        if (! in_array($sortBy, self::ALLOWED_SORTS, true)) {
            $sortBy = 'updated_at';
            $sortDir = 'desc';
        }

        $query->orderBy($sortBy, $sortDir);

        if ($sortBy !== 'id') {
            $query->orderByDesc('id');
        }
    }

    private function applyStatusKeywordFilter(Builder $query, string $rawSearch): void
    {
        $ascii = Str::ascii(Str::lower($rawSearch));

        if (str_contains($ascii, 'xuat ban') || str_contains($ascii, 'cong khai') || str_contains($ascii, 'publish')) {
            $query->orWhere('status', 'published');
        } elseif (str_contains($ascii, 'nhap') || str_contains($ascii, 'draft')) {
            $query->orWhere('status', 'draft');
        } elseif (str_contains($ascii, 'luu tru') || str_contains($ascii, 'archiv')) {
            $query->orWhere('status', 'archived');
        }
    }

    private function applyPriorityKeywordFilter(Builder $query, string $rawSearch): void
    {
        $ascii = Str::ascii(Str::lower($rawSearch));

        if (str_contains($ascii, 'noi bat') || str_contains($ascii, 'khan') || str_contains($ascii, 'cao') || $ascii === 'high') {
            $query->orWhere('priority_level', 2);
        } elseif (str_contains($ascii, 'binh thuong') || str_contains($ascii, 'tieu chuan') || $ascii === 'normal') {
            $query->orWhere('priority_level', 1);
        } elseif (str_contains($ascii, 'thap') || $ascii === 'low') {
            $query->orWhere('priority_level', 0);
        }
    }

    private function applyCategoryRelationSearch(Builder $query, string $search): void
    {
        $query->orWhereHas('category', function (Builder $categoryQuery) use ($search): void {
            $categoryQuery->whereLike('news_category_name', $search, caseSensitive: false)
                ->orWhereLike('slug', $search, caseSensitive: false);
        });
    }

    private function applyUserRelationSearch(Builder $query, string $relation, string $search, string $rawSearch): void
    {
        $query->orWhereHas($relation, function (Builder $userQuery) use ($search, $rawSearch): void {
            $userQuery->whereLike('username', $search, caseSensitive: false)
                ->orWhereLike('email', $search, caseSensitive: false)
                ->orWhereLike('phone', $search, caseSensitive: false);

            if (is_numeric($rawSearch)) {
                $userQuery->orWhere('id', (int) $rawSearch);
            }
        });
    }

    private function applyDateFilter(Builder $query, string $rawSearch): void
    {
        $pattern = $this->extractDatePattern($rawSearch);
        if ($pattern === null) {
            return;
        }

        $likePattern = '%'.$pattern.'%';
        $query->orWhere('published_at', 'like', $likePattern)
            ->orWhere('created_at', 'like', $likePattern)
            ->orWhere('updated_at', 'like', $likePattern);
    }

    private function extractDatePattern(string $rawSearch): ?string
    {
        $pattern = null;

        if (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+(\d{1,2}:\d{2}))?$/', $rawSearch, $matches)) {
            $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
            $time = ! empty($matches[4]) ? ' '.$matches[4] : '';
            $pattern = "{$matches[3]}-{$month}-{$day}{$time}";
        } elseif (preg_match('/^(\d{1,2})[\/\-](\d{1,2})$/', $rawSearch, $matches)) {
            $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
            $pattern = "-{$month}-{$day}";
        } elseif (preg_match('/^(\d{1,2})[\/\-](\d{4})$/', $rawSearch, $matches)) {
            $month = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $pattern = "{$matches[2]}-{$month}";
        }

        return $pattern;
    }
}
