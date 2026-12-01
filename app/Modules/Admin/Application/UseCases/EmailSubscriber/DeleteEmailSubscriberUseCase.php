<?php

namespace App\Modules\Admin\Application\UseCases\EmailSubscriber;

use App\Modules\Admin\Application\Services\EmailSubscriber\EmailSubscriberService;

class DeleteEmailSubscriberUseCase
{
    protected EmailSubscriberService $service;

    public function __construct(EmailSubscriberService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
