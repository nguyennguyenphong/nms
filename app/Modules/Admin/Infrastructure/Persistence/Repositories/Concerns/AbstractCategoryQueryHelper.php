<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/**
 * Shared query filtering and sorting logic for admin category repositories.
 */
abstract class AbstractCategoryQueryHelper
{
    abstract protected function nameColumn(): string;

    /**
     * @return list<string>
     */
    abstract protected function allowedSorts(): array;

    public function applySearchFilter(Builder $query, string $rawSearchInput): void
    {
        $rawSearch = trim($rawSearchInput);
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
        $search = '%'.$escapedSearch.'%';
        $nameColumn = $this->nameColumn();

        $query->where(function (Builder $q) use ($search, $rawSearch, $nameColumn): void {
            if (is_numeric($rawSearch)) {
                $q->where('id', (int) $rawSearch);
            }

            $q->orWhereLike($nameColumn, $search, caseSensitive: false)
                ->orWhereLike('slug', $search, caseSensitive: false)
                ->orWhereLike('description', $search, caseSensitive: false)
                ->orWhereLike('display_order', $search, caseSensitive: false)
                ->orWhereLike('created_at', $search, caseSensitive: false)
                ->orWhereLike('updated_at', $search, caseSensitive: false);

            $this->applyStatusFilter($q, $rawSearch);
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

        if (! in_array($sortBy, $this->allowedSorts(), true)) {
            $sortBy = 'updated_at';
            $sortDir = 'desc';
        }

        $query->orderBy($sortBy, $sortDir);

        if ($sortBy !== 'id') {
            $query->orderByDesc('id');
        }
    }

    private function applyStatusFilter(Builder $query, string $rawSearch): void
    {
        $normalized = Str::lower($rawSearch);
        $ascii = Str::ascii($normalized);

        if (str_contains($normalized, 'hiển') || str_contains($ascii, 'hien') || str_contains($ascii, 'active')) {
            $query->orWhere('is_active', true);
        } elseif (str_contains($normalized, 'ẩn') || $ascii === 'an' || str_contains($ascii, 'inactive') || str_contains($ascii, 'hidden')) {
            $query->orWhere('is_active', false);
        }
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
        $query->orWhere('created_at', 'like', $likePattern)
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
