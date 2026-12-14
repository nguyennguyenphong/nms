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
            registrableType: $model->registrable_type,
            registrableId: $model->registrable_id,
            buddhistId: $model->buddhist_id,
            fullName: $model->full_name,
            phone: $model->phone,
            email: $model->email,
            numberOfGuests: $model->number_of_guests,
            specialRequest: $model->special_request,
            status: $model->status,
            approvedBy: $model->approved_by,
            approvedAt: $this->parseCarbon($model->approved_at),
            checkedInAt: $this->parseCarbon($model->checked_in_at),
            paymentRequired: $model->payment_required,
            donationId: $model->donation_id,
            deletedAt: $this->parseCarbon($model->deleted_at),
            createdAt: $this->parseCarbon($model->created_at),
            updatedAt: $this->parseCarbon($model->updated_at),
            createdBy: $model->created_by,
            updatedBy: $model->updated_by
        );
    }
}
