<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleRule;

use App\Modules\Admin\Application\Services\TempleRule\TempleRuleService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleRule as TempleRuleEntity;

class GetTempleRuleDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleRuleService $service,
    ) {}

    public function execute(int $id): TempleRuleEntity
    {
        return $this->service->findById($id);
    }
}
