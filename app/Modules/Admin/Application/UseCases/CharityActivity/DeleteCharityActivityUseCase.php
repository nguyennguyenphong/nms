<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\CharityActivity;

use App\Modules\Admin\Application\Services\CharityActivity\CharityActivityService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteCharityActivityUseCase extends BaseUseCase
{
    public function __construct(protected CharityActivityService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
