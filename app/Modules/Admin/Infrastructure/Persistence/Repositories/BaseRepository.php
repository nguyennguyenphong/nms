<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Modules\Admin\Domain\Exceptions\ConcurrencyException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Throwable;

/**
 * Base class for Eloquent-backed repository implementations.
 *
 * Centralizes pagination parsing, optimistic locking assertions,
 * scalar/date normalization, and standard record deletion.
 */
abstract class BaseRepository
{
    protected const CONCURRENCY_MESSAGE = 'Data has been updated by another session. Please reload and try again.';

    protected function assertOptimisticLock(int $dbVersion, int $expectedVersion): void
    {
        if ($dbVersion !== $expectedVersion) {
            throw new ConcurrencyException(static::CONCURRENCY_MESSAGE);
        }
    }

    /**
     * Delete a model record by ID, throwing NotFoundException if absent.
     *
     * @param  Builder<Model>  $query
     */
    protected function deleteRecordById(Builder $query, int $id, string $notFoundMessage): bool
    {
        $record = $query->where('id', $id)->first();

        if ($record === null) {
            throw new NotFoundException($notFoundMessage);
        }

        return (bool) $record->delete();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    protected function resolvePerPage(array $filters, int $default = 10): int
    {
        return max(1, (int) ($filters['per_page'] ?? $default));
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    protected function resolvePage(array $filters): int
    {
        return max(1, (int) ($filters['page'] ?? 1));
    }

    protected function parseCarbon(mixed $value): ?Carbon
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

    protected function parseNullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }
}
