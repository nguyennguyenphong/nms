<?php

namespace App\Admin\Application\UseCases\TempleAbbot;

use App\Admin\Services\TempleAbbot\TempleAbbotService;

class DeleteTempleAbbotUseCase
{
    public function __construct(private readonly TempleAbbotService $service) {}

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
