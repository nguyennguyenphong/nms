<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNews;

use App\Modules\Admin\Application\DTOs\TempleNews\TempleNewsDTO;
use App\Modules\Admin\Application\Services\TempleNews\TempleNewsService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleNews as TempleNewsEntity;
use Illuminate\Support\Facades\Auth;

class CreateTempleNewsUseCase extends BaseUseCase
{
    public function __construct(
        protected readonly TempleNewsService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleNewsEntity
    {
        $adminId = Auth::guard('admin')->id();
        $userId = $adminId !== null ? (int) $adminId : $this->resolveAuthId();

        $dto = TempleNewsDTO::forCreate(
            data: $data,
            userId: $userId
        );

        return $this->service->create($dto);
    }
}
