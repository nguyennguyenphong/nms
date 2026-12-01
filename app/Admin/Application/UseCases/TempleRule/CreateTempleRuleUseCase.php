<?php

namespace App\Admin\Application\UseCases\TempleRule;

use App\Admin\Application\DTOs\TempleRule\TempleRuleDTO;
use App\Admin\Domain\Entities\TempleRule;
use App\Admin\Services\TempleRule\TempleRuleService;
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
