<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Taggable;

use App\Modules\Admin\Application\Services\Taggable\TaggableService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteTaggableUseCase extends BaseUseCase
{
    public function __construct(protected TaggableService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
