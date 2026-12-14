<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationTemplate;

use App\Modules\Admin\Application\Services\TempleNotificationTemplate\TempleNotificationTemplateService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTempleNotificationTemplateUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationTemplateService $service,
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
