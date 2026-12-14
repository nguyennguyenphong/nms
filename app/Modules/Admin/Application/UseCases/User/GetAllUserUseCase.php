<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\User;

use App\Modules\Admin\Application\Services\User\UserService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\User as UserEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllUserUseCase extends BaseUseCase
{
    public function __construct(
        protected UserService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    /**
     * @return array<int, UserEntity>
     */
    public function getAll(): array
    {
        return $this->service->getAll();
    }
}
