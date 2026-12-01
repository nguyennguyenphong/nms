<?php

namespace App\Admin\Application\UseCases\TempleRule;

use App\Admin\Domain\Entities\TempleRule;
use App\Admin\Services\TempleRule\TempleRuleService;

class GetAllTempleRuleUseCase
{
    protected TempleRuleService $service;

    public function __construct(TempleRuleService $service)
    {
        $this->service = $service;
    }

    /** @return TempleRule[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
