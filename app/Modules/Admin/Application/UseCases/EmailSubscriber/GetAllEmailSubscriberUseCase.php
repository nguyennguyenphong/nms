<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\EmailSubscriber;

use App\Modules\Admin\Application\Services\EmailSubscriber\EmailSubscriberService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\EmailSubscriber;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllEmailSubscriberUseCase extends BaseUseCase
{
    public function __construct(protected EmailSubscriberService $service) {}

    /**
     * @param  array<string, mixed>|null  $filters
     * @return LengthAwarePaginator|array<int, EmailSubscriber>
     */
    public function execute(?array $filters = null)
    {
        if ($filters === null) {
            return $this->service->getAll();
        }

        return $this->service->getPaginated($filters);
    }

    /**
     * @return array<string, int>
     */
    public function getCounts(): array
    {
        return $this->service->getCounts();
    }
}
