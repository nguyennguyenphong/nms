<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\EventRegistration;

use App\Modules\Admin\Application\Services\EventRegistration\EventRegistrationService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\EventRegistration as EventRegistrationEntity;
use Carbon\Carbon;

class UpdateEventRegistrationUseCase extends BaseUseCase
{
    public function __construct(protected EventRegistrationService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): EventRegistrationEntity
    {
        $existing = $this->service->findById($id);
        $entity = EventRegistrationEntity::update(
            id: $existing->getId(),
            registrableType: isset($data['registrable_type']) ? (string) $data['registrable_type'] : $existing->getRegistrableType(),
            registrableId: isset($data['registrable_id']) ? (int) $data['registrable_id'] : $existing->getRegistrableId(),
            buddhistId: isset($data['buddhist_id']) ? (int) $data['buddhist_id'] : $existing->getBuddhistId(),
            fullName: isset($data['full_name']) ? (string) $data['full_name'] : $existing->getFullName(),
            phone: isset($data['phone']) ? (string) $data['phone'] : $existing->getPhone(),
            email: isset($data['email']) ? (string) $data['email'] : $existing->getEmail(),
            numberOfGuests: isset($data['number_of_guests']) ? (int) $data['number_of_guests'] : $existing->getNumberOfGuests(),
            specialRequest: isset($data['special_request']) ? (string) $data['special_request'] : $existing->getSpecialRequest(),
            status: isset($data['status']) ? (string) $data['status'] : $existing->getStatus(),
            approvedBy: isset($data['approved_by']) ? (int) $data['approved_by'] : $existing->getApprovedBy(),
            approvedAt: isset($data['approved_at']) ? ($data['approved_at'] instanceof Carbon ? $data['approved_at'] : Carbon::parse((string) $data['approved_at'])) : $existing->getApprovedAt(),
            checkedInAt: isset($data['checked_in_at']) ? ($data['checked_in_at'] instanceof Carbon ? $data['checked_in_at'] : Carbon::parse((string) $data['checked_in_at'])) : $existing->getCheckedInAt(),
            paymentRequired: isset($data['payment_required']) ? (bool) $data['payment_required'] : $existing->getPaymentRequired(),
            donationId: isset($data['donation_id']) ? (int) $data['donation_id'] : $existing->getDonationId(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
