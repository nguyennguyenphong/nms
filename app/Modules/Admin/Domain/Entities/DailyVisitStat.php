<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;
use InvalidArgumentException;

/**
 * Domain entity representing aggregated daily site visit statistics.
 */
class DailyVisitStat extends BaseEntity
{
    private function __construct(
        int $id,
        private Carbon $statDate,
        private int $pageviews,
        private int $uniqueVisitors,
        private ?Carbon $createdAt = null,
        private ?Carbon $updatedAt = null,
    ) {
        $this->id = $id;

        $this->validate();
    }

    /**
     * Create a new domain entity instance before persistence.
     */
    public static function create(
        Carbon|string $statDate,
        int $pageviews = 0,
        int $uniqueVisitors = 0,
    ): self {
        $parsedDate = self::parseNullableCarbon($statDate)
            ?? throw new InvalidArgumentException('Stat date must be valid.');

        return new self(
            id: 0,
            statDate: $parsedDate->startOfDay(),
            pageviews: $pageviews,
            uniqueVisitors: $uniqueVisitors,
        );
    }

    /**
     * Reconstitute a domain entity from persistence / model layer.
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function reconstitute(array $attributes): self
    {
        $parsedDate = self::parseNullableCarbon($attributes['stat_date'] ?? null)
            ?? Carbon::today();

        return new self(
            id: (int) ($attributes['id'] ?? 0),
            statDate: $parsedDate->startOfDay(),
            pageviews: (int) ($attributes['pageviews'] ?? 0),
            uniqueVisitors: (int) ($attributes['unique_visitors'] ?? 0),
            createdAt: self::parseNullableCarbon($attributes['created_at'] ?? null),
            updatedAt: self::parseNullableCarbon($attributes['updated_at'] ?? null),
        );
    }

    public function recordVisit(int $pageviews = 1, int $uniqueVisitors = 0): void
    {
        self::assertNonNegative($pageviews, 'Recorded pageviews increment must not be negative.');
        self::assertNonNegative($uniqueVisitors, 'Recorded unique visitors increment must not be negative.');

        $this->pageviews += $pageviews;
        $this->uniqueVisitors += $uniqueVisitors;
    }

    private function validate(): void
    {
        self::assertNonNegative($this->pageviews, 'Pageviews must not be negative.');
        self::assertNonNegative($this->uniqueVisitors, 'Unique visitors must not be negative.');
    }

    public function getStatDate(): Carbon
    {
        return $this->statDate;
    }

    public function getPageviews(): int
    {
        return $this->pageviews;
    }

    public function getUniqueVisitors(): int
    {
        return $this->uniqueVisitors;
    }

    public function getCreatedAt(): ?Carbon
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?Carbon
    {
        return $this->updatedAt;
    }
}
