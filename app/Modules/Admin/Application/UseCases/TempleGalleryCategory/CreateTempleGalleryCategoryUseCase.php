<?php

namespace App\Modules\Admin\Application\UseCases\TempleGalleryCategory;

use App\Modules\Admin\Application\DTOs\TempleGalleryCategory\TempleGalleryCategoryDTO;
use App\Modules\Admin\Application\Services\TempleGalleryCategory\TempleGalleryCategoryService;
use App\Modules\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use Illuminate\Support\Facades\Auth;

class CreateTempleGalleryCategoryUseCase
{
    public function __construct(
        protected TempleGalleryCategoryService $service
    ) {}

    public function execute(array $data, ?int $userId = null): TempleGalleryCategoryEntity
    {
        $userId ??= Auth::guard('admin')->id() ?? Auth::id();
        $dto = TempleGalleryCategoryDTO::forCreate($data, $userId ? (int) $userId : null);

        return $this->service->create($dto);
    }
}
