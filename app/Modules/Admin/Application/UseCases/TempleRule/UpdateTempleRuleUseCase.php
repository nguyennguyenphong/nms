<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleRule;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleRule\TempleRuleDTO;
use App\Modules\Admin\Application\Services\TempleRule\TempleRuleService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class UpdateTempleRuleUseCase extends BaseUseCase
{
    public function __construct(
        private readonly TempleRuleService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $dto = TempleRuleDTO::forUpdate(
            id: $id,
            data: $data,
            userId: $this->resolveAuthId(),
        );

        return $this->service->update($dto);
    }
}
