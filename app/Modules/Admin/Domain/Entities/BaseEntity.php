<?php

declare(strict_types=1);

namespace App\Modules\Admin\Domain\Entities;

use Carbon\Carbon;
use InvalidArgumentException;
use Throwable;

/**
 * Base class for enterprise domain entities.
 *
 * Provides identity tracking, scalar normalization, and common invariant assertions.
 */
abstract class BaseEntity
{
    protected int $id = 0;

    public function getId(): int
    {
        return $this->id;
    }

    public function isPersisted(): bool
    {
        return $this->id > 0;
    }

    /**
     * Normalize an optional string value, returning null when empty or whitespace-only.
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

    protected static function parseNullableFloat(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (float) $value;
    }

    protected static function parseNullableCarbon(mixed $value): ?Carbon
    {
        if ($value instanceof Carbon) {
            return $value;
        }

        $parsed = null;

        if ($value !== null && $value !== '') {
            try {
                $parsed = Carbon::parse((string) $value);
            } catch (Throwable) {
                $parsed = null;
            }
        }

        return $parsed;
    }

    protected static function assertNotEmpty(string $value, string $message): void
    {
        if (trim($value) === '') {
            throw new InvalidArgumentException($message);
        }
    }

    protected static function assertMinLength(string $value, int $minLength, string $message): void
    {
        if (mb_strlen($value) < $minLength) {
            throw new InvalidArgumentException($message);
        }
    }

    protected static function assertMaxLength(?string $value, int $maxLength, string $message): void
    {
        if ($value !== null && mb_strlen($value) > $maxLength) {
            throw new InvalidArgumentException($message);
        }
    }

    protected static function assertNonNegative(int|float $value, string $message): void
    {
        if ($value < 0) {
            throw new InvalidArgumentException($message);
        }
    }
}
