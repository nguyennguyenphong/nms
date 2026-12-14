<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Application\Contracts\Repositories\Concerns\PaginatableRepositoryInterface;
use App\Modules\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;

/**
 * @extends BaseRepositoryInterface<EmailSubscriberEntity>
 */
interface EmailSubscriberRepositoryInterface extends BaseRepositoryInterface, PaginatableRepositoryInterface
{
    /**
     * @return array<int, EmailSubscriberEntity>
     */
    public function getAll(): array;

    public function create(EmailSubscriberEntity $entity): EmailSubscriberEntity;

    public function findById(int $id): EmailSubscriberEntity;

    public function update(EmailSubscriberEntity $entity): EmailSubscriberEntity;

    /**
     * @return array<string, mixed>
     */
    public function getCounts(): array;
}
