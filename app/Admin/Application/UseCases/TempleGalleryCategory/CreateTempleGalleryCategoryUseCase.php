<?php

namespace App\Admin\Application\UseCases\TempleGalleryCategory;

use App\Admin\Application\DTOs\TempleGalleryCategory\TempleGalleryCategoryDTO;
use App\Admin\Domain\Entities\TempleGalleryCategory as TempleGalleryCategoryEntity;
use App\Admin\Services\TempleGalleryCategory\TempleGalleryCategoryService;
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
