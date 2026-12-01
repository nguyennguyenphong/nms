<?php

namespace App\Admin\Application\UseCases\TempleRule;

use App\Admin\Services\TempleRule\TempleRuleService;

class DeleteTempleRuleUseCase
{
    protected TempleRuleService $service;

    public function __construct(TempleRuleService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
