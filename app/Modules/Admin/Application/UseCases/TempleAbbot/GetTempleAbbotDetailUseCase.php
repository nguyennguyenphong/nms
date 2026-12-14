<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleAbbot;

use App\Modules\Admin\Application\Services\TempleAbbot\TempleAbbotService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleAbbot as TempleAbbotEntity;

class GetTempleAbbotDetailUseCase extends BaseUseCase
{
    public function __construct(private readonly TempleAbbotService $service) {}

    public function execute(int $id): TempleAbbotEntity
    {
        return $this->service->findById($id);
    }
}
