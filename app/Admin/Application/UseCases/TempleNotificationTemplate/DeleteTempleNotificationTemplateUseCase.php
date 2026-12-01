<?php

namespace App\Admin\Application\UseCases\TempleNotificationTemplate;

use App\Admin\Services\TempleNotificationTemplate\TempleNotificationTemplateService;

class DeleteTempleNotificationTemplateUseCase
{
    protected TempleNotificationTemplateService $service;

    public function __construct(TempleNotificationTemplateService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
