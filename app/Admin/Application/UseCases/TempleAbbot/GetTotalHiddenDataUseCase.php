<?php

namespace App\Admin\Application\UseCases\TempleAbbot;

use App\Admin\Services\TempleAbbot\TempleAbbotService;

class GetTotalHiddenDataUseCase
{
    public function __construct(private readonly TempleAbbotService $service) {}

    public function execute(): int
    {
        return $this->service->getTotalHiddenData();
    }
}
