<?php

namespace App\Admin\Application\UseCases\TempleNotificationTemplate;

use App\Admin\Domain\Entities\TempleNotificationTemplate as TempleNotificationTemplateEntity;
use App\Admin\Services\TempleNotificationTemplate\TempleNotificationTemplateService;

class GetTempleNotificationTemplateDetailUseCase
{
    protected TempleNotificationTemplateService $service;

    public function __construct(TempleNotificationTemplateService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleNotificationTemplateEntity
    {
        return $this->service->findByCode($code);
    }
}
