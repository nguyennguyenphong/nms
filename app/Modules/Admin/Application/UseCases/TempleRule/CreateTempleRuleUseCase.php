<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleRule;

use App\Modules\Admin\Application\DTOs\TempleRule\TempleRuleDTO;
use App\Modules\Admin\Application\Services\TempleRule\TempleRuleService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleRule;

class CreateTempleRuleUseCase extends BaseUseCase
{
    public function __construct(
        private readonly TempleRuleService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleRule
    {
        $dto = TempleRuleDTO::forCreate(
            data: $data,
            userId: $this->resolveAuthId(),
        );

        return $this->service->create($dto);
    }
}
