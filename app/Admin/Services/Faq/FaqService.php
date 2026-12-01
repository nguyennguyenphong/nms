<?php

namespace App\Admin\Services\Faq;

use App\Admin\Domain\Entities\Faq as FaqEntity;
use App\Admin\Repositories\Contracts\FaqRepositoryInterface;
use Illuminate\Support\Facades\DB;

class FaqService
{
    protected FaqRepositoryInterface $repository;

    public function __construct(FaqRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /** @return FaqEntity[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function create(FaqEntity $entity): FaqEntity
    {
        return DB::transaction(fn () => $this->repository->create($entity));
    }

    public function findByCode(string $code): FaqEntity
    {
        return $this->repository->findByCode($code);
    }

    public function update(FaqEntity $entity): FaqEntity
    {
        return DB::transaction(fn () => $this->repository->update($entity));
    }

    public function delete(string $code): bool
    {
        return DB::transaction(fn () => $this->repository->delete($code));
    }
}
