<?php

namespace App\Admin\Application\UseCases\TempleAbbot;

use App\Admin\Domain\Entities\TempleAbbot as TempleAbbotEntity;
use App\Admin\Services\TempleAbbot\TempleAbbotService;

class GetTempleAbbotDetailUseCase
{
    public function __construct(private readonly TempleAbbotService $service) {}

    public function execute(string $code): TempleAbbotEntity
    {
        return $this->service->findByCode($code);
    }
}
