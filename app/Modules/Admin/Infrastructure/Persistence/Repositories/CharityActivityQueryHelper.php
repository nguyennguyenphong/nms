<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Domain\Enums\CharityActivityStatus;
use App\Modules\Admin\Domain\Enums\CharityActivityType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class CharityActivityQueryHelper
{
    public function applySearchFilter(Builder $query, string $rawSearchInput): void
    {
        $rawSearch = trim($rawSearchInput);
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $rawSearch);
        $search = '%'.$escapedSearch.'%';

        $query->where(function (Builder $q) use ($search, $rawSearch): void {
            $this->applyDirectAndNumericConditions($q, $search, $rawSearch);
            $this->applyRelationConditions($q, $search, $rawSearch);
            $this->applyEnumTextConditions($q, $rawSearch);
            $this->applyDateConditions($q, $rawSearch);
        });
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function applyFilters(Builder $query, array $filters): void
    {
        if (! empty($filters['status'])) {
            $query->where('status', (string) $filters['status']);
        }

        if (! empty($filters['fund_id'])) {
            $query->where('fund_id', (int) $filters['fund_id']);
        }
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function applySorting(Builder $query, array $filters): void
    {
        $sortBy = $filters['sort_by'] ?? 'updated_at';
        $sortDir = ($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $allowedSorts = [
            'id',
            'title',
            'slug',
            'type',
            'status',
            'target_amount',
            'raised_amount',
            'start_date',
            'end_date',
            'created_by',
            'updated_by',
            'created_at',
            'updated_at',
        ];

        $column = in_array($sortBy, $allowedSorts, true) ? $sortBy : 'updated_at';
        $query->orderBy($column, $sortDir);
    }

    private function applyDirectAndNumericConditions(Builder $q, string $search, string $rawSearch): void
    {
        $this->applyIdCondition($q, $rawSearch);

        $q->orWhereLike('title', $search, caseSensitive: false)
            ->orWhereLike('slug', $search, caseSensitive: false)
            ->orWhereLike('description', $search, caseSensitive: false)
            ->orWhereLike('content', $search, caseSensitive: false)
            ->orWhereLike('address', $search, caseSensitive: false)
            ->orWhereLike('start_date', $search, caseSensitive: false)
            ->orWhereLike('end_date', $search, caseSensitive: false)
            ->orWhereLike('created_at', $search, caseSensitive: false)
            ->orWhereLike('updated_at', $search, caseSensitive: false);

        if (is_numeric($rawSearch)) {
            $numericValue = (float) $rawSearch;
            $q->orWhere('target_amount', $numericValue)
                ->orWhere('raised_amount', $numericValue);
        }
    }

    private function applyRelationConditions(Builder $q, string $search, string $rawSearch): void
    {
        $q->orWhereHas('fund', function (Builder $fundQuery) use ($search, $rawSearch): void {
            $fundQuery->where(function (Builder $subQuery) use ($search, $rawSearch): void {
                $subQuery->whereLike('fund_name', $search, caseSensitive: false);
                $this->applyIdCondition($subQuery, $rawSearch, true);
            });
        });

        foreach (['creator', 'updater'] as $relation) {
            $q->orWhereHas($relation, function (Builder $userQuery) use ($search, $rawSearch): void {
                $userQuery->where(function (Builder $subQuery) use ($search, $rawSearch): void {
                    $subQuery->whereLike('username', $search, caseSensitive: false)
                        ->orWhereLike('email', $search, caseSensitive: false)
                        ->orWhereLike('phone', $search, caseSensitive: false);
                    $this->applyIdCondition($subQuery, $rawSearch, true);
                });
            });
        }

        $q->orWhereHas('tags', function (Builder $tagQuery) use ($search): void {
            $tagQuery->where(function (Builder $subQuery) use ($search): void {
                $subQuery->whereLike('name', $search, caseSensitive: false)
                    ->orWhereLike('slug', $search, caseSensitive: false);
            });
        });
    }

    private function applyEnumTextConditions(Builder $q, string $rawSearch): void
    {
        $normalized = Str::lower($rawSearch);
        $ascii = Str::ascii($normalized);

        $matchedStatuses = $this->resolveEnumValuesFromKeyword(CharityActivityStatus::cases(), $normalized, $ascii);
        if ($matchedStatuses !== []) {
            $q->orWhereIn('status', $matchedStatuses);
        }

        $matchedTypes = $this->resolveEnumValuesFromKeyword(CharityActivityType::cases(), $normalized, $ascii);
        if ($matchedTypes !== []) {
            $q->orWhereIn('type', $matchedTypes);
        }
    }

    /**
     * @param  list<CharityActivityStatus|CharityActivityType>  $cases
     * @return list<string>
     */
    private function resolveEnumValuesFromKeyword(array $cases, string $normalized, string $ascii): array
    {
        if (mb_strlen($normalized) < 2) {
            return [];
        }

        $matched = [];
        foreach ($cases as $enumCase) {
            $candidates = [
                $enumCase->value,
                str_replace('_', ' ', $enumCase->value),
            ];

            foreach (['vi', 'en', 'zh'] as $locale) {
                $label = Str::lower($enumCase->label($locale));
                $candidates[] = $label;
                $candidates[] = Str::ascii($label);
            }

            foreach ($candidates as $candidate) {
                if ($candidate === '' || mb_strlen($candidate) < 2) {
                    continue;
                }

                if (
                    str_contains($candidate, $normalized)
                    || ($ascii !== '' && str_contains($candidate, $ascii))
                    || str_contains($normalized, $candidate)
                    || ($ascii !== '' && str_contains($ascii, $candidate))
                ) {
                    $matched[] = $enumCase->value;
                    break;
                }
            }
        }

        return $matched;
    }

    private function applyDateConditions(Builder $q, string $rawSearch): void
    {
        $datePattern = $this->extractFormattedDatePattern($rawSearch);
        if ($datePattern === null) {
            return;
        }

        $likePattern = '%'.$datePattern.'%';
        $q->orWhereLike('start_date', $likePattern, caseSensitive: false)
            ->orWhereLike('end_date', $likePattern, caseSensitive: false)
            ->orWhereLike('created_at', $likePattern, caseSensitive: false)
            ->orWhereLike('updated_at', $likePattern, caseSensitive: false);
    }

    private function extractFormattedDatePattern(string $rawSearch): ?string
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

    private function applyIdCondition(Builder $query, string $candidate, bool $useOr = false): void
    {
        if (is_numeric($candidate)) {
            if ($useOr) {
                $query->orWhere('id', (int) $candidate);
            } else {
                $query->where('id', (int) $candidate);
            }
        }
    }
}
