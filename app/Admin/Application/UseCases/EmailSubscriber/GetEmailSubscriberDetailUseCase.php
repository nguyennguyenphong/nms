<?php

namespace App\Admin\Application\UseCases\EmailSubscriber;

use App\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;
use App\Admin\Services\EmailSubscriber\EmailSubscriberService;

class GetEmailSubscriberDetailUseCase
{
    protected EmailSubscriberService $service;

    public function __construct(EmailSubscriberService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): EmailSubscriberEntity
    {
        return $this->service->findByCode($code);
    }
}
