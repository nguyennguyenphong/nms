<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\EventRegistration as EventRegistrationEntity;

/**
 * @extends BaseRepositoryInterface<EventRegistrationEntity>
 */
interface EventRegistrationRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * @return array<int, EventRegistrationEntity>
     */
    public function getAll(): array;

    public function create(EventRegistrationEntity $entity): EventRegistrationEntity;

    public function findById(int $id): EventRegistrationEntity;

    public function update(EventRegistrationEntity $entity): EventRegistrationEntity;
}
