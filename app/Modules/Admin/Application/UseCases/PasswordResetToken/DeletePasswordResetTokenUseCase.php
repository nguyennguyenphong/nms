<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PasswordResetToken;

use App\Modules\Admin\Application\Services\PasswordResetToken\PasswordResetTokenService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeletePasswordResetTokenUseCase extends BaseUseCase
{
    public function __construct(
        protected PasswordResetTokenService $service
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
