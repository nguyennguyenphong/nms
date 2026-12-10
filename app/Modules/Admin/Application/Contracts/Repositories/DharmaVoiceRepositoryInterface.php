<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\DharmaVoice as DharmaVoiceEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface DharmaVoiceRepositoryInterface
{
    /**
     * @return array<int, DharmaVoiceEntity>
     */
    public function getAll(): array;

    public function create(DharmaVoiceEntity $entity): DharmaVoiceEntity;

    public function findById(int $id): DharmaVoiceEntity;

    public function update(DharmaVoiceEntity $entity): DharmaVoiceEntity;

    public function delete(int $id): bool;

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getPaginated(array $filters): LengthAwarePaginator;

    /**
     * @return array{total: int, active: int, hidden: int, deleted: int}
     */
    public function getStats(): array;

    public function getTotalVoices(): int;

    public function getTotalDeletedData(): int;

    public function getTotalHiddenData(): int;
}
