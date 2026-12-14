<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\Shared;

/**
 * Base class for Application Data Transfer Objects.
 *
 * Centralizes scalar normalization and array-extraction helpers.
 */
abstract class BaseDTO
{
    /**
     * Normalize an optional string, returning null when missing, empty, or whitespace-only.
     */
    protected static function normalizeNullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }

    protected static function parseNullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }

    protected static function parsePositiveInt(mixed $value): ?int
    {
        if ($value === null || $value === '' || (int) $value <= 0) {
            return null;
        }

        return (int) $value;
    }

    protected static function parseNullableFloat(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (float) $value;
    }

    protected static function parseBool(mixed $value, bool $default = false): bool
    {
        if ($value === null) {
            return $default;
        }

        return (bool) $value;
    }
}
