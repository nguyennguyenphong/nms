<?php

namespace App\Admin\Application\UseCases\TempleAbbot;

use App\Admin\Application\DTOs\Shared\UpdateResult;
use App\Admin\Application\DTOs\TempleAbbot\TempleAbbotDTO;
use App\Admin\Services\TempleAbbot\TempleAbbotService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleAbbotUseCase
{
    public function __construct(private readonly TempleAbbotService $service) {}

    public function execute(string $code, array $data): UpdateResult
    {
        $dto = TempleAbbotDTO::forUpdate(
            data: $data,
            code: $code,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->update($dto);
    }
}
