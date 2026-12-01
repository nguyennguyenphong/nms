<?php

namespace App\Admin\Application\UseCases\TempleAbbot;

use App\Admin\Application\DTOs\TempleAbbot\TempleAbbotDTO;
use App\Admin\Domain\Entities\TempleAbbot;
use App\Admin\Services\TempleAbbot\TempleAbbotService;
use Illuminate\Support\Facades\Auth;

class CreateTempleAbbotUseCase
{
    public function __construct(private readonly TempleAbbotService $service) {}

    public function execute(array $data): TempleAbbot
    {
        $dto = TempleAbbotDTO::forCreate(
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->create($dto);
    }
}
