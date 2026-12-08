<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\DharmaVoice;

use App\Modules\Admin\Application\DTOs\DharmaVoice\DharmaVoiceDTO;
use App\Modules\Admin\Application\Services\DharmaVoice\DharmaVoiceService;
use App\Modules\Admin\Domain\Entities\DharmaVoice as DharmaVoiceEntity;
use Illuminate\Support\Facades\Auth;

class CreateDharmaVoiceUseCase
{
    public function __construct(
        protected DharmaVoiceService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): DharmaVoiceEntity
    {
        $userId = Auth::guard('admin')->id() ?? Auth::id();
        $dto = DharmaVoiceDTO::forCreate($data, $userId ? (int) $userId : null);

        return $this->service->create($dto);
    }
}
