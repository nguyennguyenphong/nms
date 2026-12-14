<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Setting;

use App\Modules\Admin\Application\Services\Setting\SettingService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Setting as SettingEntity;

class GetSettingDetailUseCase extends BaseUseCase
{
    public function __construct(protected SettingService $service) {}

    public function execute(int $id): SettingEntity
    {
        return $this->service->findById($id);
    }
}
