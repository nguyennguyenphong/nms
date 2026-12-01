<?php

namespace App\Admin\Application\UseCases\TempleNotificationTemplate;

use App\Admin\Services\TempleNotificationTemplate\TempleNotificationTemplateService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllTempleNotificationTemplateUseCase
{
    protected TempleNotificationTemplateService $service;

    public function __construct(TempleNotificationTemplateService $service)
    {
        $this->service = $service;
    }

    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }
}
