<?php

namespace App\Modules\Admin\Application\UseCases\TempleAbbot;

use App\Modules\Admin\Application\Services\TempleAbbot\TempleAbbotService;

class GetTotalDeletedDataUseCase
{
    public function __construct(private readonly TempleAbbotService $service) {}

    public function execute(): int
    {
        return $this->service->getTotalDeletedData();
    }
}
