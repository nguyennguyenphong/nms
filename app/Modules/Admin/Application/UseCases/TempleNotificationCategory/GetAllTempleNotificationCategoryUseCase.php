<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationCategory;

use App\Modules\Admin\Application\Services\TempleNotificationCategory\TempleNotificationCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllTempleNotificationCategoryUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationCategoryService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function execute(array $filters): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }
}
