<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleScripture;

use App\Modules\Admin\Application\DTOs\TempleScripture\TempleScriptureDTO;
use App\Modules\Admin\Application\Services\TempleScripture\TempleScriptureService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;

class CreateTempleScriptureUseCase extends BaseUseCase
{
    public function __construct(
        protected readonly TempleScriptureService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleScriptureEntity
    {
        $dto = TempleScriptureDTO::forCreate(
            data: $data,
            userId: $this->resolveAuthId(),
        );

        return $this->service->create($dto);
    }
}
