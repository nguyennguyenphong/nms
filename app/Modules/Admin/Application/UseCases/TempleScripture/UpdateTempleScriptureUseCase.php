<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleScripture;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleScripture\TempleScriptureDTO;
use App\Modules\Admin\Application\Services\TempleScripture\TempleScriptureService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class UpdateTempleScriptureUseCase extends BaseUseCase
{
    public function __construct(
        protected readonly TempleScriptureService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $dto = TempleScriptureDTO::forUpdate(
            data: $data,
            id: $id,
            userId: $this->resolveAuthId(),
        );

        return $this->service->update($dto);
    }
}
