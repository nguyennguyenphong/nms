<?php

namespace App\Modules\Admin\Application\UseCases\TempleGalleryCategory;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleGalleryCategory\TempleGalleryCategoryDTO;
use App\Modules\Admin\Application\Services\TempleGalleryCategory\TempleGalleryCategoryService;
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
