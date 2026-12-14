<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\DharmaVoiceCategory;

use App\Modules\Admin\Application\Services\DharmaVoiceCategory\DharmaVoiceCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllDharmaVoiceCategoryUseCase extends BaseUseCase
{
    public function __construct(
        private readonly DharmaVoiceCategoryService $service
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator|array<int, DharmaVoiceCategory>
     */
    public function execute(array $filters = [], bool $paginated = true, bool $onlyActive = false): LengthAwarePaginator|array
    {
        if ($paginated) {
            return $this->service->getPaginated($filters);
        }

        return $this->service->getAll($onlyActive);
    }
}
