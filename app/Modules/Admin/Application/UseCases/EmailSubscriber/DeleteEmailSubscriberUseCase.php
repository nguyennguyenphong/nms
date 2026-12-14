<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\EmailSubscriber;

use App\Modules\Admin\Application\Services\EmailSubscriber\EmailSubscriberService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteEmailSubscriberUseCase extends BaseUseCase
{
    public function __construct(protected EmailSubscriberService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
