<?php

namespace App\Admin\Application\UseCases\TempleNewsCategory;

use App\Admin\Application\DTOs\TempleNewsCategory\TempleNewsCategoryDTO;
use App\Admin\Domain\Entities\TempleNewsCategory as TempleNewsCategoryEntity;
use App\Admin\Services\TempleNewsCategory\TempleNewsCategoryService;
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
