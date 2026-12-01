<?php

namespace App\Modules\Admin\Application\UseCases\Faq;

use App\Modules\Admin\Application\Services\Faq\FaqService;
use App\Modules\Admin\Domain\Entities\Faq as FaqEntity;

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
