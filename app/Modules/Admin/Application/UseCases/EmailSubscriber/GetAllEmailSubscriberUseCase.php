<?php

namespace App\Modules\Admin\Application\UseCases\EmailSubscriber;

use App\Modules\Admin\Application\Services\EmailSubscriber\EmailSubscriberService;

class GetAllEmailSubscriberUseCase
{
    protected EmailSubscriberService $service;

    public function __construct(EmailSubscriberService $service)
    {
        $this->service = $service;
    }

    public function execute(?array $filters = null)
    {
        if ($filters === null) {
            return $this->service->getAll();
        }

        return $this->service->getPaginated($filters);
    }

    public function getCounts(): array
    {
        return $this->service->getCounts();
    }
}
