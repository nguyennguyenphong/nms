<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PersonalAccessToken;

use App\Modules\Admin\Application\Services\PersonalAccessToken\PersonalAccessTokenService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeletePersonalAccessTokenUseCase extends BaseUseCase
{
    public function __construct(
        protected PersonalAccessTokenService $service
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
