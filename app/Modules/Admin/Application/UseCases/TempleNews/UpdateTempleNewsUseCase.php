<?php

namespace App\Modules\Admin\Application\UseCases\TempleNews;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleNews\TempleNewsDTO;
use App\Modules\Admin\Application\Services\TempleNews\TempleNewsService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleNewsUseCase
{
    public function __construct(
        protected readonly TempleNewsService $service
    ) {}

    public function execute(int $id, array $data): UpdateResult
    {
        $dto = TempleNewsDTO::forUpdate($data, $id, Auth::id() ? (int) Auth::id() : null);

        return $this->service->update($dto);
    }
}
