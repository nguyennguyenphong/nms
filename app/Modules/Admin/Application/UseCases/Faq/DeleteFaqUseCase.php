<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Faq;

use App\Modules\Admin\Application\Services\Faq\FaqService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteFaqUseCase extends BaseUseCase
{
    public function __construct(protected FaqService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
