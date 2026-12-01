<?php

namespace App\Modules\Admin\Application\UseCases\TempleAbbot;

use App\Modules\Admin\Application\DTOs\TempleAbbot\TempleAbbotDTO;
use App\Modules\Admin\Application\Services\TempleAbbot\TempleAbbotService;
use App\Modules\Admin\Domain\Entities\TempleAbbot;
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
