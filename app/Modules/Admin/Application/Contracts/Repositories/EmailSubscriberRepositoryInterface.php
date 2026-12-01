<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface EmailSubscriberRepositoryInterface
{
    /** @return EmailSubscriberEntity[] */
    public function getAll(): array;

    public function create(EmailSubscriberEntity $entity): EmailSubscriberEntity;

    public function findById(int $id): EmailSubscriberEntity;

    public function update(EmailSubscriberEntity $entity): EmailSubscriberEntity;

    public function delete(int $id): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function getCounts(): array;
}
