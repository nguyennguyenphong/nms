<?php

namespace App\Admin\Application\UseCases\Faq;

use App\Admin\Domain\Entities\Faq as FaqEntity;
use App\Admin\Services\Faq\FaqService;

class GetFaqDetailUseCase
{
    protected FaqService $service;

    public function __construct(FaqService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): FaqEntity
    {
        return $this->service->findByCode($code);
    }
}
