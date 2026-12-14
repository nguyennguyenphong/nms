<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNewsCategory;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleNewsCategory\TempleNewsCategoryDTO;
use App\Modules\Admin\Application\Services\TempleNewsCategory\TempleNewsCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class UpdateTempleNewsCategoryUseCase extends BaseUseCase
{
    public function __construct(
        protected readonly TempleNewsCategoryService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $dto = TempleNewsCategoryDTO::forUpdate(
            id: $id,
            data: $data,
            userId: $this->resolveAuthId(),
        );

        return $this->service->update($dto);
    }
}
