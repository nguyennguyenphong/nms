<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\MediaFolder;

use App\Modules\Admin\Application\Services\MediaFolder\MediaFolderService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\MediaFolder as MediaFolderEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllMediaFolderUseCase extends BaseUseCase
{
    public function __construct(
        protected MediaFolderService $service
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }

    /**
     * @return array<int, MediaFolderEntity>
     */
    public function getAll(): array
    {
        return $this->service->getAll();
    }
}
