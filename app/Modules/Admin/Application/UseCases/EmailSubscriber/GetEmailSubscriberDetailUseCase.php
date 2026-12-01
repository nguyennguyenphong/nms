<?php

namespace App\Modules\Admin\Application\UseCases\EmailSubscriber;

use App\Modules\Admin\Application\Services\EmailSubscriber\EmailSubscriberService;
use App\Modules\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;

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
