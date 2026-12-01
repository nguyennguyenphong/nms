<?php

namespace App\Admin\Application\UseCases\TempleNews;

use App\Admin\Application\DTOs\Shared\UpdateResult;
use App\Admin\Application\DTOs\TempleNews\TempleNewsDTO;
use App\Admin\Services\TempleNews\TempleNewsService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleNewsUseCase
{
    public function __construct(
        protected readonly TempleNewsService $service
    ) {}

    public function execute(string $code, array $data): UpdateResult
    {
        $dto = TempleNewsDTO::forUpdate($data, $code, Auth::id() ? (int) Auth::id() : null);

        return $this->service->update($dto);
    }
}
