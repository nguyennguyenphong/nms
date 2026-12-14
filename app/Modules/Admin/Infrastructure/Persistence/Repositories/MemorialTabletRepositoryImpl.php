<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\MemorialTablet as MemorialTabletModel;
use App\Modules\Admin\Application\Contracts\Repositories\MemorialTabletRepositoryInterface;
use App\Modules\Admin\Domain\Entities\MemorialTablet as MemorialTabletEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class MemorialTabletRepositoryImpl extends BaseRepository implements MemorialTabletRepositoryInterface
{
    protected MemorialTabletModel $model;

    public function __construct(MemorialTabletModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, MemorialTabletEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, MemorialTabletModel> $models */
        $models = $this->model
            ->newQuery()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (MemorialTabletModel $model): MemorialTabletEntity => $this->mapToEntity($model)
            )
            ->all();
    }

    public function getTotalMemorialTablets(): int
    {
        return $this->model->newQuery()->count();
    }

    public function create(MemorialTabletEntity $entity): MemorialTabletEntity
    {
        $model = $this->model->create([
            'tablet_type' => $entity->getTabletType(),
            'registrant_buddhist_id' => $entity->getRegistrantBuddhistId(),
            'subject_name' => $entity->getSubjectName(),
            'dharma_name' => $entity->getDharmaName(),
            'date_of_birth' => $entity->getDateOfBirth()?->toDateString(),
            'date_of_death' => $entity->getDateOfDeath()?->toDateString(),
            'relationship' => $entity->getRelationship(),
            'location_in_hall' => $entity->getLocationInHall(),
            'start_date' => $entity->getStartDate()?->toDateString(),
            'end_date' => $entity->getEndDate()?->toDateString(),
            'fee_donation_id' => $entity->getFeeDonationId(),
            'status' => $entity->getStatus(),
            'note' => $entity->getNote(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): MemorialTabletEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('MemorialTablet not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(MemorialTabletEntity $entity): MemorialTabletEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'tablet_type' => $entity->getTabletType(),
            'registrant_buddhist_id' => $entity->getRegistrantBuddhistId(),
            'subject_name' => $entity->getSubjectName(),
            'dharma_name' => $entity->getDharmaName(),
            'date_of_birth' => $entity->getDateOfBirth()?->toDateString(),
            'date_of_death' => $entity->getDateOfDeath()?->toDateString(),
            'relationship' => $entity->getRelationship(),
            'location_in_hall' => $entity->getLocationInHall(),
            'start_date' => $entity->getStartDate()?->toDateString(),
            'end_date' => $entity->getEndDate()?->toDateString(),
            'fee_donation_id' => $entity->getFeeDonationId(),
            'status' => $entity->getStatus(),
            'note' => $entity->getNote(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('MemorialTablet with identifier not found');
        }

        return true;
    }

    private function mapToEntity(MemorialTabletModel $model): MemorialTabletEntity
    {
        return new MemorialTabletEntity(
            id: $model->id,
            tabletType: $model->tablet_type,
            registrantBuddhistId: $model->registrant_buddhist_id,
            subjectName: $model->subject_name,
            dharmaName: $model->dharma_name,
            dateOfBirth: $this->parseCarbon($model->date_of_birth),
            dateOfDeath: $this->parseCarbon($model->date_of_death),
            relationship: $model->relationship,
            locationInHall: $model->location_in_hall,
            startDate: $this->parseCarbon($model->start_date),
            endDate: $this->parseCarbon($model->end_date),
            feeDonationId: $model->fee_donation_id,
            status: $model->status,
            note: $model->note,
            deletedAt: $this->parseCarbon($model->deleted_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by
        );
    }
}
