<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\EventRegistration as EventRegistrationEntity;

interface EventRegistrationRepositoryInterface
{
    /** @return EventRegistrationEntity[] */
    public function getAll(): array;

    public function create(EventRegistrationEntity $entity): EventRegistrationEntity;

    public function findById(int $id): EventRegistrationEntity;

    public function update(EventRegistrationEntity $entity): EventRegistrationEntity;

    public function delete(int $id): bool;
}
