<?php

declare(strict_types=1);

namespace App\Modules\Admin\Infrastructure\Persistence\Repositories;

use App\Models\EventRegistration as EventRegistrationModel;
use App\Modules\Admin\Application\Contracts\Repositories\EventRegistrationRepositoryInterface;
use App\Modules\Admin\Domain\Entities\EventRegistration as EventRegistrationEntity;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use Illuminate\Database\Eloquent\Collection;

class EventRegistrationRepositoryImpl extends BaseRepository implements EventRegistrationRepositoryInterface
{
    protected EventRegistrationModel $model;

    public function __construct(EventRegistrationModel $model)
    {
        $this->model = $model;
    }

    /**
     * @return array<int, EventRegistrationEntity>
     */
    public function getAll(): array
    {
        /** @var Collection<int, EventRegistrationModel> $models */
        $models = $this->model->query()
            ->orderByDesc('updated_at')
            ->get();

        return $models
            ->map(fn (EventRegistrationModel $model): EventRegistrationEntity => $this->mapToEntity($model))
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

    private function mapToEntity(EventRegistrationModel $model): EventRegistrationEntity
    {
        return new EventRegistrationEntity(
            id: $model->id,
            registrable_type: $model->registrable_type,
            registrable_id: $model->registrable_id,
            buddhist_id: $model->buddhist_id,
            full_name: $model->full_name,
            phone: $model->phone,
            email: $model->email,
            number_of_guests: $model->number_of_guests,
            special_request: $model->special_request,
            status: $model->status,
            approved_by: $model->approved_by,
            approved_at: $this->parseCarbon($model->approved_at),
            checked_in_at: $this->parseCarbon($model->checked_in_at),
            payment_required: $model->payment_required,
            donation_id: $model->donation_id,
            deleted_at: $this->parseCarbon($model->deleted_at),
            created_at: $this->parseCarbon($model->created_at),
            updated_at: $this->parseCarbon($model->updated_at),
            created_by: $model->created_by,
            updated_by: $model->updated_by
        );
    }
}
