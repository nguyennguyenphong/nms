<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\DharmaVoice;

use App\Modules\Admin\Application\Services\DharmaVoice\DharmaVoiceService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\DharmaVoice as DharmaVoiceEntity;

class GetDharmaVoiceDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected DharmaVoiceService $service
    ) {}

    public function execute(int $id): DharmaVoiceEntity
    {
        return $this->service->findById($id);
    }
}
