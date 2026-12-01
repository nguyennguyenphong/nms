<?php

namespace App\Modules\Admin\Application\UseCases\TempleRule;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleRule\TempleRuleDTO;
use App\Modules\Admin\Application\Services\TempleRule\TempleRuleService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleRuleUseCase
{
    public function __construct(private readonly TempleRuleService $service) {}

    public function execute(int $id, array $data): UpdateResult
    {
        $dto = TempleRuleDTO::forUpdate(
            id: $id,
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->update($dto);
    }
}
