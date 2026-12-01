<?php

namespace App\Modules\Admin\Application\UseCases\EventRegistration;

use App\Modules\Admin\Application\Services\EventRegistration\EventRegistrationService;
use App\Modules\Admin\Domain\Entities\EventRegistration as EventRegistrationEntity;
use Illuminate\Support\Facades\Auth;

class UpdateEventRegistrationUseCase
{
    protected EventRegistrationService $service;

    public function __construct(EventRegistrationService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): EventRegistrationEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = EventRegistrationEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            registrable_type: isset($data['registrable_type']) ? $data['registrable_type'] : $existing->getRegistrableType(),
            registrable_id: isset($data['registrable_id']) ? $data['registrable_id'] : $existing->getRegistrableId(),
            buddhist_id: isset($data['buddhist_id']) ? $data['buddhist_id'] : $existing->getBuddhistId(),
            full_name: isset($data['full_name']) ? $data['full_name'] : $existing->getFullName(),
            phone: isset($data['phone']) ? $data['phone'] : $existing->getPhone(),
            email: isset($data['email']) ? $data['email'] : $existing->getEmail(),
            number_of_guests: isset($data['number_of_guests']) ? $data['number_of_guests'] : $existing->getNumberOfGuests(),
            special_request: isset($data['special_request']) ? $data['special_request'] : $existing->getSpecialRequest(),
            status: isset($data['status']) ? $data['status'] : $existing->getStatus(),
            approved_by: isset($data['approved_by']) ? $data['approved_by'] : $existing->getApprovedBy(),
            approved_at: isset($data['approved_at']) ? $data['approved_at'] : $existing->getApprovedAt(),
            checked_in_at: isset($data['checked_in_at']) ? $data['checked_in_at'] : $existing->getCheckedInAt(),
            payment_required: isset($data['payment_required']) ? $data['payment_required'] : $existing->getPaymentRequired(),
            donation_id: isset($data['donation_id']) ? $data['donation_id'] : $existing->getDonationId(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
