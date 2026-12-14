<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Domain\Enums\DonationPaymentMethod;
use App\Modules\Admin\Domain\Enums\DonationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class DonationQueryHelper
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
        if (! empty($filters['fund_id'])) {
            $query->where('fund_id', (int) $filters['fund_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', (string) $filters['status']);
        }

        if (! empty($filters['payment_method'])) {
            $query->where('payment_method', (string) $filters['payment_method']);
        }

        if (! empty($filters['charity_activity_id'])) {
            $query->where('charity_activity_id', (int) $filters['charity_activity_id']);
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
            'donor_name',
            'amount',
            'payment_method',
            'status',
            'confirmed_at',
            'created_at',
            'updated_at',
        ];

        $column = in_array($sortBy, $allowedSorts, true) ? $sortBy : 'updated_at';
        $query->orderBy($column, $sortDir);
    }

    private function applyDirectAndNumericConditions(Builder $q, string $search, string $rawSearch): void
    {
        $this->applyIdCondition($q, $rawSearch);

        $q->orWhereLike('donor_name', $search, caseSensitive: false)
            ->orWhereLike('donor_phone', $search, caseSensitive: false)
            ->orWhereLike('donor_email', $search, caseSensitive: false)
            ->orWhereLike('currency', $search, caseSensitive: false)
            ->orWhereLike('payment_reference', $search, caseSensitive: false)
            ->orWhereLike('dedication_note', $search, caseSensitive: false)
            ->orWhereLike('receipt_url', $search, caseSensitive: false)
            ->orWhereLike('confirmed_at', $search, caseSensitive: false)
            ->orWhereLike('created_at', $search, caseSensitive: false)
            ->orWhereLike('updated_at', $search, caseSensitive: false);

        if (is_numeric($rawSearch)) {
            $q->orWhere('amount', (float) $rawSearch);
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

        $q->orWhereHas('buddhist', function (Builder $buddhistQuery) use ($search, $rawSearch): void {
            $buddhistQuery->where(function (Builder $subQuery) use ($search, $rawSearch): void {
                $subQuery->whereLike('full_name', $search, caseSensitive: false)
                    ->orWhereLike('dharma_name', $search, caseSensitive: false);
                $this->applyIdCondition($subQuery, $rawSearch, true);
            });
        });

        $q->orWhereHas('relatedEvent', function (Builder $eventQuery) use ($search, $rawSearch): void {
            $eventQuery->where(function (Builder $subQuery) use ($search, $rawSearch): void {
                $subQuery->whereLike('title', $search, caseSensitive: false)
                    ->orWhereLike('slug', $search, caseSensitive: false);
                $this->applyIdCondition($subQuery, $rawSearch, true);
            });
        });

        $q->orWhereHas('charityActivity', function (Builder $activityQuery) use ($search, $rawSearch): void {
            $activityQuery->where(function (Builder $subQuery) use ($search, $rawSearch): void {
                $subQuery->whereLike('title', $search, caseSensitive: false);
                $this->applyIdCondition($subQuery, $rawSearch, true);
            });
        });

        foreach (['creator', 'updater', 'confirmedBy'] as $relation) {
            $q->orWhereHas($relation, function (Builder $userQuery) use ($search, $rawSearch): void {
                $userQuery->where(function (Builder $subQuery) use ($search, $rawSearch): void {
                    $subQuery->whereLike('username', $search, caseSensitive: false)
                        ->orWhereLike('email', $search, caseSensitive: false)
                        ->orWhereLike('phone', $search, caseSensitive: false);
                    $this->applyIdCondition($subQuery, $rawSearch, true);
                });
            });
        }
    }

    private function applyEnumTextConditions(Builder $q, string $rawSearch): void
    {
        $normalized = Str::lower($rawSearch);
        $ascii = Str::ascii($normalized);

        $matchedStatuses = $this->resolveEnumValuesFromKeyword(DonationStatus::cases(), $normalized, $ascii);
        if ($matchedStatuses !== []) {
            $q->orWhereIn('status', $matchedStatuses);
        }

        $matchedPaymentMethods = $this->resolveEnumValuesFromKeyword(DonationPaymentMethod::cases(), $normalized, $ascii);
        if ($matchedPaymentMethods !== []) {
            $q->orWhereIn('payment_method', $matchedPaymentMethods);
        }
    }

    /**
     * @param  list<DonationStatus|DonationPaymentMethod>  $cases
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
        $q->orWhereLike('confirmed_at', $likePattern, caseSensitive: false)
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
