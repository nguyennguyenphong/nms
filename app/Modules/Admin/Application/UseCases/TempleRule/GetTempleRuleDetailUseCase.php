<?php

namespace App\Modules\Admin\Application\UseCases\TempleRule;

use App\Modules\Admin\Application\Services\TempleRule\TempleRuleService;
use App\Modules\Admin\Domain\Entities\TempleRule as TempleRuleEntity;

class GetTempleRuleDetailUseCase
{
    protected TempleRuleService $service;

    public function __construct(TempleRuleService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleRuleEntity
    {
        return $this->service->findByCode($code);
    }
}
