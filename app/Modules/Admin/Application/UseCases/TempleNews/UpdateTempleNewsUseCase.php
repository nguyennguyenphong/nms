<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNews;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleNews\TempleNewsDTO;
use App\Modules\Admin\Application\Services\TempleNews\TempleNewsService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class UpdateTempleNewsUseCase extends BaseUseCase
{
    public function __construct(
        protected readonly TempleNewsService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $dto = TempleNewsDTO::forUpdate($data, $id, $this->resolveAuthId());

        return $this->service->update($dto);
    }
}
