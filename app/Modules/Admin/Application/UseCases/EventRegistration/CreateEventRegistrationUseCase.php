<?php

namespace App\Modules\Admin\Application\UseCases\EventRegistration;

use App\Modules\Admin\Application\Services\EventRegistration\EventRegistrationService;
use App\Modules\Admin\Domain\Entities\EventRegistration as EventRegistrationEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateEventRegistrationUseCase
{
    protected EventRegistrationService $service;

    public function __construct(EventRegistrationService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): EventRegistrationEntity
    {
        $entity = EventRegistrationEntity::create(
            code: (string) Str::uuid7(),
            registrable_type: isset($data['registrable_type']) ? $data['registrable_type'] : null,
            registrable_id: isset($data['registrable_id']) ? $data['registrable_id'] : null,
            buddhist_id: isset($data['buddhist_id']) ? $data['buddhist_id'] : null,
            full_name: isset($data['full_name']) ? $data['full_name'] : null,
            phone: isset($data['phone']) ? $data['phone'] : null,
            email: isset($data['email']) ? $data['email'] : null,
            number_of_guests: isset($data['number_of_guests']) ? $data['number_of_guests'] : null,
            special_request: isset($data['special_request']) ? $data['special_request'] : null,
            status: isset($data['status']) ? $data['status'] : null,
            approved_by: isset($data['approved_by']) ? $data['approved_by'] : null,
            approved_at: isset($data['approved_at']) ? $data['approved_at'] : null,
            checked_in_at: isset($data['checked_in_at']) ? $data['checked_in_at'] : null,
            payment_required: isset($data['payment_required']) ? $data['payment_required'] : null,
            donation_id: isset($data['donation_id']) ? $data['donation_id'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
