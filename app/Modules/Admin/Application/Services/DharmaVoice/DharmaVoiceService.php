<?php

namespace App\Modules\Admin\Application\Services\DharmaVoice;

use App\Modules\Admin\Application\Contracts\Repositories\DharmaVoiceRepositoryInterface;
use App\Modules\Admin\Domain\Entities\DharmaVoice as DharmaVoiceEntity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class DharmaVoiceService
{
    protected DharmaVoiceRepositoryInterface $repository;

    public function __construct(DharmaVoiceRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return DharmaVoiceEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(DharmaVoiceEntity $entity): DharmaVoiceEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): DharmaVoiceEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(DharmaVoiceEntity $entity): DharmaVoiceEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }

    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    public function getTotalVoices(): int
    {
        return $this->repository->getTotalVoices();
    }

    public function getTotalDeletedData(): int
    {
        return $this->repository->getTotalDeletedData();
    }

    public function getTotalHiddenData(): int
    {
        return $this->repository->getTotalHiddenData();
    }
}
