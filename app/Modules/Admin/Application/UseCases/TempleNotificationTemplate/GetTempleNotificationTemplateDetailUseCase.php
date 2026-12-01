<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationTemplate;

use App\Modules\Admin\Application\Services\TempleNotificationTemplate\TempleNotificationTemplateService;
use App\Modules\Admin\Domain\Entities\TempleNotificationTemplate as TempleNotificationTemplateEntity;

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
