<?php

namespace App\Admin\Application\UseCases\TempleNews;

use App\Admin\Application\DTOs\TempleNews\TempleNewsDTO;
use App\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use App\Admin\Services\TempleNews\TempleNewsService;
use Illuminate\Support\Facades\Auth;

class CreateTempleNewsUseCase
{
    public function __construct(
        protected readonly TempleNewsService $service
    ) {}

    public function execute(array $data): TempleNewsEntity
    {
        $dto = TempleNewsDTO::forCreate(
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($dto);
    }
}
