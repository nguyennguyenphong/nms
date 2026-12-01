<?php

namespace App\Modules\Admin\Application\UseCases\TempleNewsCategory;

use App\Modules\Admin\Application\DTOs\TempleNewsCategory\TempleNewsCategoryDTO;
use App\Modules\Admin\Application\Services\TempleNewsCategory\TempleNewsCategoryService;
use App\Modules\Admin\Domain\Entities\TempleNewsCategory as TempleNewsCategoryEntity;
use Illuminate\Support\Facades\Auth;

class CreateTempleNewsCategoryUseCase
{
    public function __construct(
        protected readonly TempleNewsCategoryService $service
    ) {}

    public function execute(array $data): TempleNewsCategoryEntity
    {
        $dto = TempleNewsCategoryDTO::forCreate(
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->create($dto);
    }
}
