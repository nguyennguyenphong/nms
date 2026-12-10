<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\DharmaVoice;

use App\Modules\Admin\Application\Services\DharmaVoice\DharmaVoiceService;
use Illuminate\Pagination\LengthAwarePaginator;

class GetAllDharmaVoiceUseCase
{
    public function __construct(
        protected DharmaVoiceService $service
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPaginated($filters);
    }
}
