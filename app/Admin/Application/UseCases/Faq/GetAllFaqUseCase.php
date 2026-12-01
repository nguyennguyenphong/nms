<?php

namespace App\Admin\Application\UseCases\Faq;

use App\Admin\Domain\Entities\Faq;
use App\Admin\Services\Faq\FaqService;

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
