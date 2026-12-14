<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PasswordResetToken;

use App\Modules\Admin\Application\Services\PasswordResetToken\PasswordResetTokenService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PasswordResetToken;

class GetAllPasswordResetTokenUseCase extends BaseUseCase
{
    public function __construct(
        protected PasswordResetTokenService $service
    ) {}

    /**
     * @return array<int, PasswordResetToken>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
