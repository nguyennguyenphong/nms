<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleRule;

use App\Modules\Admin\Application\Services\TempleRule\TempleRuleService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleRule as TempleRuleEntity;

class GetTempleRuleUseCase extends BaseUseCase
{
    public function __construct(
        private readonly TempleRuleService $service,
    ) {}

    public function execute(): ?TempleRuleEntity
    {
        return $this->service->get();
    }
}
