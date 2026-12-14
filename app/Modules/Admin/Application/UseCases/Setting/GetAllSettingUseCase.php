<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Setting;

use App\Modules\Admin\Application\Services\Setting\SettingService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Setting;

class GetAllSettingUseCase extends BaseUseCase
{
    public function __construct(protected SettingService $service) {}

    /** @return array<int, Setting> */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
