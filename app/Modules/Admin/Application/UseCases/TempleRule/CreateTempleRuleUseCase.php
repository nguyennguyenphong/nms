<?php

namespace App\Modules\Admin\Application\UseCases\TempleRule;

use App\Modules\Admin\Application\DTOs\TempleRule\TempleRuleDTO;
use App\Modules\Admin\Application\Services\TempleRule\TempleRuleService;
use App\Modules\Admin\Domain\Entities\TempleRule;
use Illuminate\Support\Facades\Auth;

class CreateTempleRuleUseCase
{
    public function __construct(private readonly TempleRuleService $service) {}

    public function execute(array $data): TempleRule
    {
        $dto = TempleRuleDTO::forCreate(
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->create($dto);
    }
}
