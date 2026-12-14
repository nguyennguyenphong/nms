<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleGalleryCategory;

use App\Modules\Admin\Application\DTOs\TempleGalleryCategory\TempleGalleryCategoryDTO;
use App\Modules\Admin\Application\Services\TempleGalleryCategory\TempleGalleryCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use Illuminate\Support\Facades\Auth;

class CreateTempleGalleryCategoryUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleGalleryCategoryService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data, ?int $userId = null): TempleGalleryCategoryEntity
    {
        $adminId = Auth::guard('admin')->id();
        $userId ??= $adminId !== null ? (int) $adminId : $this->resolveAuthId();
        $dto = TempleGalleryCategoryDTO::forCreate($data, $userId);

        return $this->service->create($dto);
    }
}
