<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PersonalAccessToken;

use App\Modules\Admin\Application\Services\PersonalAccessToken\PersonalAccessTokenService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PersonalAccessToken as PersonalAccessTokenEntity;

class GetPersonalAccessTokenDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected PersonalAccessTokenService $service
    ) {}

    public function execute(int $id): PersonalAccessTokenEntity
    {
        return $this->service->findById($id);
    }
}
