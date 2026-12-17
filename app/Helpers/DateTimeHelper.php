<?php

namespace App\Helpers;

use App\Modules\Common\Application\Services\Setting\SystemSettingService;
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
     * Format any date-time value using system `date_format` and `timezone` settings.
     */
    public static function formatDateTime(
        DateTimeInterface|string|null $value,
        ?string $fallback = self::DEFAULT_FALLBACK,
        string $timeFormat = self::TIME_FORMAT,
    ): string {
        return self::formatNullableDateTime($value, $timeFormat) ?? ($fallback ?? self::DEFAULT_FALLBACK);
    }

    /**
     * Format any date-time value or return null when empty.
     */
    public static function formatNullableDateTime(
        DateTimeInterface|string|null $value,
        string $timeFormat = self::TIME_FORMAT,
    ): ?string {
        if (empty($value)) {
            return null;
        }

        try {
            $carbon = self::toCarbon($value);

            return $carbon
                ->setTimezone(self::resolveTimezone())
                ->format(self::resolveDateTimeFormat($timeFormat));
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Format any date value using system `date_format` and `timezone` settings.
     */
    public static function formatDate(DateTimeInterface|string|null $value, ?string $fallback = self::DEFAULT_FALLBACK): string
    {
        return self::formatNullableDate($value) ?? ($fallback ?? self::DEFAULT_FALLBACK);
    }

    /**
     * Format any date value or return null when empty.
     */
    public static function formatNullableDate(DateTimeInterface|string|null $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        try {
            $carbon = self::toCarbon($value);

            return $carbon
                ->setTimezone(self::resolveTimezone())
                ->format(self::resolveDateFormat());
        } catch (\Throwable) {
            return null;
        }
    }

    private static function toCarbon(DateTimeInterface|string $value): Carbon
    {
        if ($value instanceof CarbonInterface) {
            return $value->copy()->toMutable();
        }

        if ($value instanceof DateTimeInterface) {
            return Carbon::instance($value);
        }

        return Carbon::parse($value);
    }

    private static function resolveDateFormat(): string
    {
        try {
            if (! function_exists('app') || ! app()->bound('config')) {
                return self::DATE_FORMAT;
            }

            return app(SystemSettingService::class)->getDateFormat(self::DATE_FORMAT);
        } catch (\Throwable) {
            return self::DATE_FORMAT;
        }
    }

    private static function resolveDateTimeFormat(string $timeFormat = self::TIME_FORMAT): string
    {
        try {
            if (! function_exists('app') || ! app()->bound('config')) {
                return self::DATE_FORMAT.' '.$timeFormat;
            }

            return app(SystemSettingService::class)->getDateTimeFormat(self::DATE_FORMAT, $timeFormat);
        } catch (\Throwable) {
            return self::DATE_FORMAT.' '.$timeFormat;
        }
    }

    private static function resolveTimezone(): string
    {
        try {
            if (! function_exists('app') || ! app()->bound('config')) {
                return date_default_timezone_get() ?: 'Asia/Ho_Chi_Minh';
            }

            return app(SystemSettingService::class)->getTimezone();
        } catch (\Throwable) {
            return date_default_timezone_get() ?: 'Asia/Ho_Chi_Minh';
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
