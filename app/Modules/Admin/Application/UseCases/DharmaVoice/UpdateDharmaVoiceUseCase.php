<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\DharmaVoice;

use App\Modules\Admin\Application\DTOs\DharmaVoice\DharmaVoiceDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\DharmaVoice\DharmaVoiceService;
use Illuminate\Support\Facades\Auth;

class UpdateDharmaVoiceUseCase
{
    public function __construct(
        protected DharmaVoiceService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $userId = Auth::guard('admin')->id() ?? Auth::id();
        $dto = DharmaVoiceDTO::forUpdate($id, $data, $userId ? (int) $userId : null);

        return $this->service->update($dto);
    }
}
