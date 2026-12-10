<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\DharmaVoice;

use App\Modules\Admin\Application\Services\DharmaVoice\DharmaVoiceService;

class DeleteDharmaVoiceUseCase
{
    public function __construct(
        protected DharmaVoiceService $service
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
