<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationTemplate;

use App\Modules\Admin\Application\Services\TempleNotificationTemplate\TempleNotificationTemplateService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllTempleNotificationTemplateUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationTemplateService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }
}
