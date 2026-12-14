<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleAbbot;

use App\Modules\Admin\Application\Services\TempleAbbot\TempleAbbotService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class GetTotalDeletedDataUseCase extends BaseUseCase
{
    public function __construct(private readonly TempleAbbotService $service) {}

    public function execute(): int
    {
        return $this->service->getTotalDeletedData();
    }
}
