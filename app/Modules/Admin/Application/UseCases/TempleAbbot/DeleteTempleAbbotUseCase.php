<?php

namespace App\Modules\Admin\Application\UseCases\TempleAbbot;

use App\Modules\Admin\Application\Services\TempleAbbot\TempleAbbotService;

class DeleteTempleAbbotUseCase
{
    public function __construct(private readonly TempleAbbotService $service) {}

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
