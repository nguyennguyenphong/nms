<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\DharmaVoiceCategory;

use App\Modules\Admin\Application\DTOs\DharmaVoiceCategory\DharmaVoiceCategoryDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\DharmaVoiceCategory\DharmaVoiceCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use Illuminate\Support\Facades\Auth;

class UpdateDharmaVoiceCategoryUseCase extends BaseUseCase
{
    public function __construct(
        protected DharmaVoiceCategoryService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $adminId = Auth::guard('admin')->id();
        $userId = $adminId !== null ? (int) $adminId : $this->resolveAuthId();
        $dto = DharmaVoiceCategoryDTO::forUpdate($id, $data, $userId);

        return $this->service->update($dto);
    }
}
