<?php

namespace App\Admin\Application\UseCases\TempleRule;

use App\Admin\Domain\Entities\TempleRule as TempleRuleEntity;
use App\Admin\Services\TempleRule\TempleRuleService;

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
