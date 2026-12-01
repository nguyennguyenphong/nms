<?php

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\EventRegistration as EventRegistrationModel;
use App\Modules\Admin\Application\Contracts\Repositories\EventRegistrationRepositoryInterface;
use App\Modules\Admin\Domain\Entities\EventRegistration as EventRegistrationEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class EventRegistrationRepositoryImpl implements EventRegistrationRepositoryInterface
{
    protected EventRegistrationModel $model;

    public function __construct(EventRegistrationModel $model)
    {
        $this->model = $model;
    }

    /** @return EventRegistrationEntity[] */
    public function getAll(): array
    {
        /** @var Collection<int, EventRegistrationModel> $models */
        $models = $this->model->query()
            ->orderByDesc('updated_at')
            ->get();
        
        return $models
            ->map(fn (EventRegistrationModel $model): EventRegistrationEntity =>
                $this->mapToEntity($model)
            )
            ->all();
    }

    public function create(EventRegistrationEntity $entity): EventRegistrationEntity
    {
        $model = $this->model->create([
            'registrable_type' => $entity->getRegistrableType(),
            'registrable_id' => $entity->getRegistrableId(),
            'buddhist_id' => $entity->getBuddhistId(),
            'full_name' => $entity->getFullName(),
            'phone' => $entity->getPhone(),
            'email' => $entity->getEmail(),
            'number_of_guests' => $entity->getNumberOfGuests(),
            'special_request' => $entity->getSpecialRequest(),
            'status' => $entity->getStatus(),
            'approved_by' => $entity->getApprovedBy(),
            'approved_at' => $entity->getApprovedAt()?->toDateString(),
            'checked_in_at' => $entity->getCheckedInAt()?->toDateString(),
            'payment_required' => $entity->getPaymentRequired(),
            'donation_id' => $entity->getDonationId(),
            'created_by' => $entity->getCreatedBy(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);

        return $this->mapToEntity($model);
    }

    public function findById(int $id): EventRegistrationEntity
    {
        $model = $this->model->query()->where('id', $id)->first();
        if ($model === null) {
            throw new NotFoundException('EventRegistration not found with ID: '.$id);
        }

        return $this->mapToEntity($model);
    }

    public function update(EventRegistrationEntity $entity): EventRegistrationEntity
    {
        $model = $this->model->query()->where('id', $entity->getId())->firstOrFail();
        $model->fill([
            'registrable_type' => $entity->getRegistrableType(),
            'registrable_id' => $entity->getRegistrableId(),
            'buddhist_id' => $entity->getBuddhistId(),
            'full_name' => $entity->getFullName(),
            'phone' => $entity->getPhone(),
            'email' => $entity->getEmail(),
            'number_of_guests' => $entity->getNumberOfGuests(),
            'special_request' => $entity->getSpecialRequest(),
            'status' => $entity->getStatus(),
            'approved_by' => $entity->getApprovedBy(),
            'approved_at' => $entity->getApprovedAt()?->toDateString(),
            'checked_in_at' => $entity->getCheckedInAt()?->toDateString(),
            'payment_required' => $entity->getPaymentRequired(),
            'donation_id' => $entity->getDonationId(),
            'updated_by' => $entity->getUpdatedBy(),
        ]);
        $model->save();

        return $this->mapToEntity($model);
    }

    public function delete(int $id): bool
    {
        $affectedRows = $this->model->query()->where('id', $id)->delete();
        if ($affectedRows === 0) {
            throw new NotFoundException('EventRegistration with identifier not found');
        }

        return true;
    }

    private function mapToEntity(EventRegistrationModel $m): EventRegistrationEntity
    {
        return new EventRegistrationEntity(
            id: $m->id,
            registrable_type: $m->registrable_type,
            registrable_id: $m->registrable_id,
            buddhist_id: $m->buddhist_id,
            full_name: $m->full_name,
            phone: $m->phone,
            email: $m->email,
            number_of_guests: $m->number_of_guests,
            special_request: $m->special_request,
            status: $m->status,
            approved_by: $m->approved_by,
            approved_at: $m->approved_at ? Carbon::parse($m->approved_at) : null,
            checked_in_at: $m->checked_in_at ? Carbon::parse($m->checked_in_at) : null,
            payment_required: $m->payment_required,
            donation_id: $m->donation_id,
            deleted_at: $m->deleted_at ? Carbon::parse($m->deleted_at) : null,
            created_at: $m->created_at ? Carbon::parse($m->created_at) : null,
            updated_at: $m->updated_at ? Carbon::parse($m->updated_at) : null,
            created_by: $m->created_by,
            updated_by: $m->updated_by
        );
    }
}
