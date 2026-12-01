<?php

namespace App\Modules\Admin\Application\UseCases\TempleScripture;

use App\Modules\Admin\Application\DTOs\TempleScripture\TempleScriptureDTO;
use App\Modules\Admin\Application\Services\TempleScripture\TempleScriptureService;
use App\Modules\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;
use Illuminate\Support\Facades\Auth;

class CreateTempleScriptureUseCase
{
    public function __construct(
        protected readonly TempleScriptureService $service
    ) {}

    public function execute(array $data): TempleScriptureEntity
    {
        $dto = TempleScriptureDTO::forCreate(
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->create($dto);
    }
}
