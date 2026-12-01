<?php

namespace App\Modules\Admin\Application\UseCases\Faq;

use App\Modules\Admin\Application\Services\Faq\FaqService;
use App\Modules\Admin\Domain\Entities\Faq;

class GetAllFaqUseCase
{
    protected FaqService $service;

    public function __construct(FaqService $service)
    {
        $this->service = $service;
    }

    /** @return Faq[] */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
