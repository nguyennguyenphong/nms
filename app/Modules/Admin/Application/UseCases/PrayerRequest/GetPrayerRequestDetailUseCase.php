<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PrayerRequest;

use App\Modules\Admin\Application\Services\PrayerRequest\PrayerRequestService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;

class GetPrayerRequestDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected PrayerRequestService $service
    ) {}

    public function execute(int $id): PrayerRequestEntity
    {
        return $this->service->findById($id);
    }
}
