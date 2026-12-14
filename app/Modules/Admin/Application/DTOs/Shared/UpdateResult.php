<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\Shared;

/**
 * Generic result DTO returned after any entity update operation.
 * Wraps the updated entity and indicates whether any field was actually changed.
 *
 * @template TEntity
 */
class UpdateResult
{
    /**
     * @param  TEntity  $entity  The updated entity instance.
     * @param  bool  $isDirty  Whether at least one field changed during the update.
     */
    public function __construct(
        public readonly mixed $entity,
        public readonly bool $isDirty
    ) {}
}
