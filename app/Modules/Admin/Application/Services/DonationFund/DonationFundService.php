<?php

namespace App\Modules\Admin\Application\Services\DonationFund;

use App\Models\Donation;
use App\Models\DonationFund as DonationFundModel;
use App\Modules\Admin\Application\Contracts\Repositories\DonationFundRepositoryInterface;
use App\Modules\Admin\Application\DTOs\DonationFund\DonationFundDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Domain\Entities\DonationFund as DonationFundEntity;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Service class handling core business logic for Donation Funds.
 */
class DonationFundService
{
    protected DonationFundRepositoryInterface $repository;

    /**
     * Create a new DonationFundService instance.
     *
     * @param  DonationFundRepositoryInterface  $repository  Repository interface for database actions.
     */
    public function __construct(DonationFundRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all donation funds.
     *
     * @return DonationFundEntity[]
     */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    /**
     * Create a new donation fund within a database transaction.
     *
     * @param  DonationFundDTO  $dto  DTO containing creation data.
     *
     * @throws BusinessException If display order collides with another fund.
     */
    public function create(DonationFundDTO $dto): DonationFundEntity
    {
        return DB::transaction(function () use ($dto) {
            $code = '';
            $slug = ! empty($dto->slug) ? Str::slug($dto->slug) : null;

            $displayOrder = $dto->display_order;
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $this->repository->getMaxDisplayOrder() + 1;
            } else {
                $conflicting = $this->repository->findByDisplayOrder($displayOrder);
                if ($conflicting) {
                    throw new BusinessException("Thứ tự hiển thị {$displayOrder} đã trùng với quỹ '{$conflicting->getFundName()}'. Vui lòng chọn số khác.");
                }
            }

            $startDate = ! empty($dto->start_date) ? Carbon::parse($dto->start_date) : null;
            $endDate = ! empty($dto->end_date) ? Carbon::parse($dto->end_date) : null;

            $entity = DonationFundEntity::create(
                code: $code,
                slug: $slug,
                fund_name: $dto->fund_name,
                description: $dto->description,
                goal_amount: $dto->goal_amount,
                raised_amount: $dto->raised_amount,
                start_date: $startDate,
                end_date: $endDate,
                is_active: $dto->is_active,
                display_order: $displayOrder,
                created_by: $dto->created_by,
                updated_by: $dto->updated_by
            );

            return $this->repository->create($entity);
        });
    }

    /**
     * Find a donation fund by code.
     *
     * @param  string  $code  Unique business code.
     */
    public function findByCode(string $code): DonationFundEntity
    {
        return $this->repository->findByCode($code);
    }

    /**
     * Update an existing donation fund within a database transaction.
     *
     * @param  DonationFundDTO  $dto  DTO containing update data.
     *
     * @throws NotFoundException If fund not found.
     * @throws BusinessException If display order collides with another fund.
     */
    public function update(DonationFundDTO $dto): UpdateResult
    {
        return DB::transaction(function () use ($dto) {
            $existingModel = $this->repository->findByCode($dto->code);

            if (! $existingModel) {
                throw new NotFoundException('Not found donation fund by '.$dto->code);
            }

            $displayOrder = $dto->display_order;
            if (empty($displayOrder) || $displayOrder <= 0) {
                $displayOrder = $existingModel->getDisplayOrder();
            } else {
                $conflicting = $this->repository->findByDisplayOrder($displayOrder);
                if ($conflicting && $conflicting->getCode() !== $dto->code) {
                    throw new BusinessException("Thứ tự hiển thị {$displayOrder} đã trùng với quỹ '{$conflicting->getFundName()}'. Vui lòng chọn số khác.");
                }
            }

            $nameChanged = trim((string) $existingModel->getFundName()) !== trim((string) $dto->fund_name);
            $slugManuallyChanged = ! empty($dto->slug) && Str::slug($dto->slug) !== $existingModel->getSlug();

            if ($slugManuallyChanged) {
                $slug = Str::slug($dto->slug);
            } elseif ($nameChanged || empty($existingModel->getSlug()) || empty($dto->slug)) {
                $modelInstance = DonationFundModel::where('code', $dto->code)->first();
                $slug = $modelInstance ? generate_unique_slug($modelInstance, $dto->fund_name) : Str::slug($dto->fund_name);
            } else {
                $slug = $existingModel->getSlug();
            }

            $startDate = ! empty($dto->start_date) ? Carbon::parse($dto->start_date) : null;
            $endDate = ! empty($dto->end_date) ? Carbon::parse($dto->end_date) : null;

            if (! $this->hasChanges($existingModel, $dto, $displayOrder, $slug, $startDate, $endDate)) {
                return new UpdateResult($existingModel, false);
            }

            $entity = DonationFundEntity::update(
                id: $existingModel->getId(),
                code: $dto->code,
                slug: $slug,
                fund_name: $dto->fund_name,
                description: $dto->description,
                goal_amount: $dto->goal_amount,
                raised_amount: $dto->raised_amount,
                start_date: $startDate,
                end_date: $endDate,
                is_active: $dto->is_active,
                display_order: $displayOrder,
                updated_by: $dto->updated_by
            );

            $updated = $this->repository->update($entity);

            return new UpdateResult($updated, true);
        });
    }

    /**
     * Delete a donation fund by code within a database transaction.
     * Cascades soft delete to associated donations, matching event category behavior.
     *
     * @param  string  $code  Unique business code.
     * @return bool True if deleted.
     */
    public function delete(string $code): bool
    {
        return DB::transaction(function () use ($code) {
            $entity = $this->repository->findByCode($code);

            if (! $entity) {
                throw new NotFoundException('Donation fund not found.');
            }

            // Cascade soft delete to associated donations
            Donation::query()
                ->where('fund_id', $entity->getId())
                ->get()
                ->each(fn (Donation $donation) => $donation->delete());

            return $this->repository->delete($code);
        });
    }

    /**
     * Get paginated list of donation funds.
     *
     * @param  array  $filters  Query parameters for search, sorting, and pagination.
     */
    public function getPaginated(array $filters): LengthAwarePaginator
    {
        return $this->repository->getPaginated($filters);
    }

    /**
     * Get total count of donation funds.
     */
    public function getTotalFunds(): int
    {
        return $this->repository->getTotalFunds();
    }

    /**
     * Get total count of active donation funds.
     */
    public function getActiveFunds(): int
    {
        return $this->repository->getTotalActiveFunds();
    }

    /**
     * Get total count of soft deleted donation funds.
     */
    public function getTotalDeletedFunds(): int
    {
        return $this->repository->getTotalDeletedFunds();
    }

    /**
     * Get total count of inactive/hidden donation funds.
     */
    public function getTotalHiddenFunds(): int
    {
        return $this->repository->getTotalHiddenFunds();
    }

    /**
     * Alias for getTotalHiddenFunds.
     */
    public function getHiddenFunds(): int
    {
        return $this->repository->getTotalHiddenFunds();
    }

    private function hasChanges(
        DonationFundEntity $entity,
        DonationFundDTO $dto,
        int $displayOrder,
        ?string $slug,
        ?Carbon $startDate,
        ?Carbon $endDate
    ): bool {
        $entityStartDate = $entity->getStartDate() ? Carbon::parse($entity->getStartDate())->format('Y-m-d') : null;
        $dtoStartDate = $startDate ? $startDate->format('Y-m-d') : null;

        $entityEndDate = $entity->getEndDate() ? Carbon::parse($entity->getEndDate())->format('Y-m-d') : null;
        $dtoEndDate = $endDate ? $endDate->format('Y-m-d') : null;

        $entityGoal = $entity->getGoalAmount() !== null ? (int) $entity->getGoalAmount() : null;
        $dtoGoal = $dto->goal_amount !== null ? (int) $dto->goal_amount : null;

        $entityRaised = $entity->getRaisedAmount() !== null ? (int) $entity->getRaisedAmount() : 0;
        $dtoRaised = $dto->raised_amount !== null ? (int) $dto->raised_amount : 0;

        return trim((string) $entity->getFundName()) !== trim((string) $dto->fund_name)
            || ($entity->getSlug() !== $slug)
            || str_replace(["\r\n", "\r"], "\n", trim((string) $entity->getDescription())) !== str_replace(["\r\n", "\r"], "\n", trim((string) $dto->description))
            || $entityGoal !== $dtoGoal
            || $entityRaised !== $dtoRaised
            || $entityStartDate !== $dtoStartDate
            || $entityEndDate !== $dtoEndDate
            || (int) $entity->getIsActive() !== (int) $dto->is_active
            || (int) $entity->getDisplayOrder() !== (int) $displayOrder;
    }
}
