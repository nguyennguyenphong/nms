<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleRule;

use App\Modules\Admin\Application\Services\TempleRule\TempleRuleService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleRule;

class GetAllTempleRuleUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleRuleService $service,
    ) {}

    /**
     * @return array<int, TempleRule>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
