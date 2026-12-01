<?php

namespace App\Modules\Admin\Application\UseCases\TempleAbbot;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleAbbot\TempleAbbotDTO;
use App\Modules\Admin\Application\Services\TempleAbbot\TempleAbbotService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleAbbotUseCase
{
    public function __construct(private readonly TempleAbbotService $service) {}

    public function execute(int $id, array $data): UpdateResult
    {
        $dto = TempleAbbotDTO::forUpdate(
            data: $data,
            id: $id,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->update($dto);
    }
}
