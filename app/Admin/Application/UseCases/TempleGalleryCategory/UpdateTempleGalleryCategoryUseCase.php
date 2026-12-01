<?php

namespace App\Admin\Application\UseCases\TempleGalleryCategory;

use App\Admin\Application\DTOs\Shared\UpdateResult;
use App\Admin\Application\DTOs\TempleGalleryCategory\TempleGalleryCategoryDTO;
use App\Admin\Services\TempleGalleryCategory\TempleGalleryCategoryService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleGalleryCategoryUseCase
{
    public function __construct(
        protected TempleGalleryCategoryService $service
    ) {}

    public function execute(string $code, array $data, ?int $userId = null): UpdateResult
    {
        $userId ??= Auth::guard('admin')->id() ?? Auth::id();
        $dto = TempleGalleryCategoryDTO::forUpdate($code, $data, $userId ? (int) $userId : null);

        return $this->service->update($dto);
    }
}
