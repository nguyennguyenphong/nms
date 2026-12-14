<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Faq;

use App\Modules\Admin\Application\Services\Faq\FaqService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Faq;

class GetAllFaqUseCase extends BaseUseCase
{
    public function __construct(protected FaqService $service) {}

    /**
     * @return array<int, Faq>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
