<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ContentSetting;

use App\Modules\Admin\Application\Services\ContentSetting\ContentSettingService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ContentSetting;

class GetAllContentSettingUseCase extends BaseUseCase
{
    public function __construct(protected ContentSettingService $service) {}

    /**
     * @return array<int, ContentSetting>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
