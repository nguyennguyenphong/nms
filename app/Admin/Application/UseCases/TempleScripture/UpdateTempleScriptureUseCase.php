<?php

namespace App\Admin\Application\UseCases\TempleScripture;

use App\Admin\Application\DTOs\Shared\UpdateResult;
use App\Admin\Application\DTOs\TempleScripture\TempleScriptureDTO;
use App\Admin\Services\TempleScripture\TempleScriptureService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleScriptureUseCase
{
    public function __construct(
        protected readonly TempleScriptureService $service
    ) {}

    public function execute(string $code, array $data): UpdateResult
    {
        $dto = TempleScriptureDTO::forUpdate(
            data: $data,
            code: $code,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->update($dto);
    }
}
