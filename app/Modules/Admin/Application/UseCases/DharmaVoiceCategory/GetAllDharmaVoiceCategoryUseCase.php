<?php

namespace App\Modules\Admin\Application\UseCases\DharmaVoiceCategory;

use App\Modules\Admin\Application\Services\DharmaVoiceCategory\DharmaVoiceCategoryService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetAllDharmaVoiceCategoryUseCase
{
    protected DharmaVoiceCategoryService $service;

    public function __construct(DharmaVoiceCategoryService $service)
    {
        $this->service = $service;
    }

    /**
     * Execute usecase
     *
     * @return LengthAwarePaginator|array
     */
    public function execute(array $filters = [], bool $paginated = true, bool $onlyActive = false): mixed
    {
        if ($paginated) {
            return $this->service->getPaginated($filters);
        }

        return $this->service->getAll($onlyActive);
    }

    public function getAll(bool $onlyActive = false): array
    {
        return $this->service->getAll($onlyActive);
    }

    public function getActive(): array
    {
        return $this->service->getActive();
    }

    public function getService(): DharmaVoiceCategoryService
    {
        return $this->service;
    }
}
