<?php

namespace App\Modules\Admin\Application\UseCases\TempleAbbot;

use App\Modules\Admin\Application\Services\TempleAbbot\TempleAbbotService;
use App\Modules\Admin\Domain\Entities\TempleAbbot as TempleAbbotEntity;

class GetTempleAbbotDetailUseCase
{
    public function __construct(private readonly TempleAbbotService $service) {}

    public function execute(string $code): TempleAbbotEntity
    {
        return $this->service->findByCode($code);
    }
}
