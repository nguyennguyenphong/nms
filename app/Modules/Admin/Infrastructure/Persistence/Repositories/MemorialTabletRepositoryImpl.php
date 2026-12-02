<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\MemorialTablet as MemorialTabletModel;
use App\Modules\Admin\Application\Contracts\Repositories\MemorialTabletRepositoryInterface;
use App\Modules\Admin\Domain\Entities\MemorialTablet as MemorialTabletEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class MemorialTabletRepositoryImpl implements MemorialTabletRepositoryInterface
{
    protected MemorialTabletModel $model;

    public function __construct(MemorialTabletModel $model)
    {
        $this->model = $model;
    }

    /** @return MemorialTabletEntity[] */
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

    private function mapToEntity(MemorialTabletModel $m): MemorialTabletEntity
    {
        return new MemorialTabletEntity(
            id: $m->id,
            tablet_type: $m->tablet_type,
            registrant_buddhist_id: $m->registrant_buddhist_id,
            subject_name: $m->subject_name,
            dharma_name: $m->dharma_name,
            date_of_birth: $m->date_of_birth ? Carbon::parse($m->date_of_birth) : null,
            date_of_death: $m->date_of_death ? Carbon::parse($m->date_of_death) : null,
            relationship: $m->relationship,
            location_in_hall: $m->location_in_hall,
            start_date: $m->start_date ? Carbon::parse($m->start_date) : null,
            end_date: $m->end_date ? Carbon::parse($m->end_date) : null,
            fee_donation_id: $m->fee_donation_id,
            status: $m->status,
            note: $m->note,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
