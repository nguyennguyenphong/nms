<?php

namespace App\Helpers;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use DateTimeInterface;

/**
 * Enterprise DateTime Helper.
 *
 * Central source of truth for date and time parsing, formatting, and standard representations.
 */
class DateTimeHelper
{
    /**
     * Standard website datetime format: Y-m-d H:i:s
     */
    public const DATETIME_FORMAT = 'Y-m-d H:i:s';

    /**
     * Standard website date format: Y-m-d
     */
    public const DATE_FORMAT = 'Y-m-d';

    /**
     * Standard website time format: H:i:s
     */
    public const TIME_FORMAT = 'H:i:s';

    /**
     * Default fallback string when value is null or empty.
     */
    public const DEFAULT_FALLBACK = '-';

    /**
     * Format any date-time value (string, DateTime, Carbon, or null) to standard website datetime (dd-mm-yyyy HH:mm).
     */
    public static function formatDateTime(DateTimeInterface|string|null $value, ?string $fallback = self::DEFAULT_FALLBACK): string
    {
        if (empty($value)) {
            return $fallback ?? self::DEFAULT_FALLBACK;
        }

        try {
            if ($value instanceof CarbonInterface) {
                return $value->format(self::DATETIME_FORMAT);
            }

            if ($value instanceof DateTimeInterface) {
                return Carbon::instance($value)->format(self::DATETIME_FORMAT);
            }

            return Carbon::parse($value)->format(self::DATETIME_FORMAT);
        } catch (\Throwable) {
            return $fallback ?? self::DEFAULT_FALLBACK;
        }
    }

    /**
     * Format any date value to standard website date (dd-mm-yyyy).
     */
    public static function formatDate(DateTimeInterface|string|null $value, ?string $fallback = self::DEFAULT_FALLBACK): string
    {
        if (empty($value)) {
            return $fallback ?? self::DEFAULT_FALLBACK;
        }

        try {
            if ($value instanceof CarbonInterface) {
                return $value->format(self::DATE_FORMAT);
            }

            if ($value instanceof DateTimeInterface) {
                return Carbon::instance($value)->format(self::DATE_FORMAT);
            }

            return Carbon::parse($value)->format(self::DATE_FORMAT);
        } catch (\Throwable) {
            return $fallback ?? self::DEFAULT_FALLBACK;
        }
    }

    /**
     * Format any time value to standard website time (HH:mm).
     */
    public static function formatTime(DateTimeInterface|string|null $value, ?string $fallback = self::DEFAULT_FALLBACK): string
    {
        if (empty($value)) {
            return $fallback ?? self::DEFAULT_FALLBACK;
        }

        try {
            if ($value instanceof CarbonInterface) {
                return $value->format(self::TIME_FORMAT);
            }

            if ($value instanceof DateTimeInterface) {
                return Carbon::instance($value)->format(self::TIME_FORMAT);
            }

            return Carbon::parse($value)->format(self::TIME_FORMAT);
        } catch (\Throwable) {
            return $fallback ?? self::DEFAULT_FALLBACK;
        }
    }

    /**
     * Get current system timestamp formatted with the standard website datetime.
     */
    public static function currentDateTime(): string
    {
        return Carbon::now()->format(self::DATETIME_FORMAT);
    }
}
