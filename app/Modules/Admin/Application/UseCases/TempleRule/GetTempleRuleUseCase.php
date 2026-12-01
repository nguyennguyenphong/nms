<?php

namespace App\Modules\Admin\Application\UseCases\TempleRule;

use App\Modules\Admin\Application\Services\TempleRule\TempleRuleService;
use App\Modules\Admin\Domain\Entities\TempleRule as TempleRuleEntity;

class GetTempleRuleUseCase
{
    public function __construct(private readonly TempleRuleService $service) {}

    public function execute(): ?TempleRuleEntity
    {
        return $this->service->get();
    }
}
