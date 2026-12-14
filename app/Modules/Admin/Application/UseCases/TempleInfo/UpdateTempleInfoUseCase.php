<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleInfo;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleInfo\TempleInfoDTO;
use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class UpdateTempleInfoUseCase extends BaseUseCase
{
    public function __construct(private readonly TempleInfoService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $dto = TempleInfoDTO::forUpdate(
            id: $id,
            data: $data,
            userId: $this->resolveAuthId(),
        );

        return $this->service->update($dto);
    }
}
