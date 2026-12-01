<?php

namespace App\Modules\Admin\Application\UseCases\TempleNews;

use App\Modules\Admin\Application\DTOs\TempleNews\TempleNewsDTO;
use App\Modules\Admin\Application\Services\TempleNews\TempleNewsService;
use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use Illuminate\Support\Facades\Auth;

class CreateTempleNewsUseCase
{
    public function __construct(
        protected readonly TempleNewsService $service
    ) {}

    public function execute(array $data): TempleNewsEntity
    {
        $userId = Auth::guard('admin')->id() ?? Auth::id();

        $dto = TempleNewsDTO::forCreate(
            data: $data,
            userId: $userId ? (int) $userId : null
        );

        return $this->service->create($dto);
    }
}
