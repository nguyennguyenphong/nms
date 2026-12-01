<?php

namespace App\Admin\Application\UseCases\Faq;

use App\Admin\Services\Faq\FaqService;

class DeleteFaqUseCase
{
    protected FaqService $service;

    public function __construct(FaqService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
