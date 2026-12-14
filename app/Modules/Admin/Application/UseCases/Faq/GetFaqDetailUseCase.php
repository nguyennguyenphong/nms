<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Faq;

use App\Modules\Admin\Application\Services\Faq\FaqService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Faq as FaqEntity;

class GetFaqDetailUseCase extends BaseUseCase
{
    public function __construct(protected FaqService $service) {}

    public function execute(int $id): FaqEntity
    {
        return $this->service->findById($id);
    }
}
