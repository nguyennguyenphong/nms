<?php

namespace App\Modules\Admin\Application\UseCases\TempleRule;

use App\Modules\Admin\Application\Services\TempleRule\TempleRuleService;
use App\Modules\Admin\Domain\Entities\TempleRule;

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
