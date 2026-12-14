<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ContentSetting;

use App\Modules\Admin\Application\Services\ContentSetting\ContentSettingService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ContentSetting as ContentSettingEntity;

class GetContentSettingDetailUseCase extends BaseUseCase
{
    public function __construct(protected ContentSettingService $service) {}

    public function execute(int $id): ContentSettingEntity
    {
        return $this->service->findById($id);
    }
}
