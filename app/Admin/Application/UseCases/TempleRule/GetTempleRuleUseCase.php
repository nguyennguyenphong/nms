<?php

namespace App\Admin\Application\UseCases\TempleRule;

use App\Admin\Domain\Entities\TempleRule as TempleRuleEntity;
use App\Admin\Services\TempleRule\TempleRuleService;

class GetTempleRuleUseCase
{
    public function __construct(private readonly TempleRuleService $service) {}

    public function execute(): ?TempleRuleEntity
    {
        return $this->service->get();
    }
}
