<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\EventRegistration;

use App\Modules\Admin\Application\Services\EventRegistration\EventRegistrationService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\EventRegistration as EventRegistrationEntity;
use Carbon\Carbon;

class CreateEventRegistrationUseCase extends BaseUseCase
{
    public function __construct(protected EventRegistrationService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): EventRegistrationEntity
    {
        $authId = $this->resolveAuthId();

        $entity = EventRegistrationEntity::create(
            registrableType: isset($data['registrable_type']) ? (string) $data['registrable_type'] : null,
            registrableId: isset($data['registrable_id']) ? (int) $data['registrable_id'] : null,
            buddhistId: isset($data['buddhist_id']) ? (int) $data['buddhist_id'] : null,
            fullName: isset($data['full_name']) ? (string) $data['full_name'] : null,
            phone: isset($data['phone']) ? (string) $data['phone'] : null,
            email: isset($data['email']) ? (string) $data['email'] : null,
            numberOfGuests: isset($data['number_of_guests']) ? (int) $data['number_of_guests'] : null,
            specialRequest: isset($data['special_request']) ? (string) $data['special_request'] : null,
            status: isset($data['status']) ? (string) $data['status'] : null,
            approvedBy: isset($data['approved_by']) ? (int) $data['approved_by'] : null,
            approvedAt: isset($data['approved_at']) ? ($data['approved_at'] instanceof Carbon ? $data['approved_at'] : Carbon::parse((string) $data['approved_at'])) : null,
            checkedInAt: isset($data['checked_in_at']) ? ($data['checked_in_at'] instanceof Carbon ? $data['checked_in_at'] : Carbon::parse((string) $data['checked_in_at'])) : null,
            paymentRequired: isset($data['payment_required']) ? (bool) $data['payment_required'] : null,
            donationId: isset($data['donation_id']) ? (int) $data['donation_id'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
