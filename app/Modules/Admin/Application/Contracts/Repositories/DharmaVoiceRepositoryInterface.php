<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\DharmaVoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface DharmaVoiceRepositoryInterface
{
    /** @return DharmaVoice[] */
    public function getAll(): array;

    public function create(DharmaVoice $entity): DharmaVoice;

    public function findByCode(string $code): DharmaVoice;

    public function update(DharmaVoice $entity): DharmaVoice;

    public function delete(string $code): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function getTotalVoices(): int;

    public function getTotalDeletedData(): int;

    public function getTotalHiddenData(): int;
}
