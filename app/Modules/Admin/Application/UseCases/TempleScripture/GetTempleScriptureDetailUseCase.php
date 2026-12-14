<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleScripture;

use App\Modules\Admin\Application\Services\TempleScripture\TempleScriptureService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;

class GetTempleScriptureDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleScriptureService $service,
    ) {}

    public function execute(int $id): TempleScriptureEntity
    {
        return $this->service->findById($id);
    }
}
