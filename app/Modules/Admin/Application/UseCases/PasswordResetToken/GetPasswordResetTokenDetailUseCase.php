<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PasswordResetToken;

use App\Modules\Admin\Application\Services\PasswordResetToken\PasswordResetTokenService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PasswordResetToken as PasswordResetTokenEntity;

class GetPasswordResetTokenDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected PasswordResetTokenService $service
    ) {}

    public function execute(int $id): PasswordResetTokenEntity
    {
        return $this->service->findById($id);
    }
}
