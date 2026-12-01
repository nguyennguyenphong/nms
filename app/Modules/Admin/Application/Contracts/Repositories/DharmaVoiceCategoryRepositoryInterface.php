<?php

namespace App\Modules\Admin\Application\Contracts\Repositories;

use App\Modules\Admin\Domain\Entities\DharmaVoiceCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface DharmaVoiceCategoryRepositoryInterface
{
    /** @return DharmaVoiceCategory[] */
    public function getAll(bool $onlyActive = false): array;

    /** @return DharmaVoiceCategory[] */
    public function getActive(): array;

    public function create(DharmaVoiceCategory $entity): DharmaVoiceCategory;

    public function findByCode(string $code): DharmaVoiceCategory;

    public function findByDisplayOrder(int $displayOrder): ?DharmaVoiceCategory;

    public function getMaxDisplayOrder(): int;

    public function update(DharmaVoiceCategory $entity): DharmaVoiceCategory;

    public function delete(string $code): bool;

    public function getPaginated(array $filters): LengthAwarePaginator;

    public function getTotalCategories(): int;

    public function getTotalActiveCategories(): int;

    public function getTotalDeletedCategories(): int;

    public function getTotalHiddenCategories(): int;

    public function getTotalDeletedData(): int;

    public function getTotalHiddenData(): int;
}
