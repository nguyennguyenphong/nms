<?php

namespace App\Admin\Application\UseCases\TempleScripture;

use App\Admin\Application\DTOs\TempleScripture\TempleScriptureDTO;
use App\Admin\Domain\Entities\TempleScripture as TempleScriptureEntity;
use App\Admin\Services\TempleScripture\TempleScriptureService;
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
