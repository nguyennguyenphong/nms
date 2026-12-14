<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Donation;

use App\Modules\Admin\Application\Services\Donation\DonationService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllDonationUseCase extends BaseUseCase
{
    public function __construct(protected DonationService $service) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }
}
