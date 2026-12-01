<?php

namespace App\Modules\Admin\Application\UseCases\TempleRule;

use App\Modules\Admin\Application\Services\TempleRule\TempleRuleService;

class DeleteTempleRuleUseCase
{
    protected TempleRuleService $service;

    public function __construct(TempleRuleService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
