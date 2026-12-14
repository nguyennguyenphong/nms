<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PersonalAccessToken;

use App\Modules\Admin\Application\Services\PersonalAccessToken\PersonalAccessTokenService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PersonalAccessToken;

class GetAllPersonalAccessTokenUseCase extends BaseUseCase
{
    public function __construct(
        protected PersonalAccessTokenService $service
    ) {}

    /**
     * @return array<int, PersonalAccessToken>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
