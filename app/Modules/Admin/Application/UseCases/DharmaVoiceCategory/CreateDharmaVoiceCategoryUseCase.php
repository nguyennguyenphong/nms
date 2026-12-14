<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\DharmaVoiceCategory;

use App\Modules\Admin\Application\DTOs\DharmaVoiceCategory\DharmaVoiceCategoryDTO;
use App\Modules\Admin\Application\Services\DharmaVoiceCategory\DharmaVoiceCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory as DharmaVoiceCategoryEntity;
use Illuminate\Support\Facades\Auth;

class CreateDharmaVoiceCategoryUseCase extends BaseUseCase
{
    public function __construct(
        protected DharmaVoiceCategoryService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): DharmaVoiceCategoryEntity
    {
        $adminId = Auth::guard('admin')->id();
        $userId = $adminId !== null ? (int) $adminId : $this->resolveAuthId();
        $dto = DharmaVoiceCategoryDTO::forCreate($data, $userId);

        return $this->service->create($dto);
    }
}
