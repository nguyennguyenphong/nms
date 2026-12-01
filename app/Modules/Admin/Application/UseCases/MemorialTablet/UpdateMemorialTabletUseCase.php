<?php

namespace App\Modules\Admin\Application\UseCases\MemorialTablet;

use App\Modules\Admin\Application\Services\MemorialTablet\MemorialTabletService;
use App\Modules\Admin\Domain\Entities\MemorialTablet as MemorialTabletEntity;
use Illuminate\Support\Facades\Auth;

class UpdateMemorialTabletUseCase
{
    protected MemorialTabletService $service;

    public function __construct(MemorialTabletService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): MemorialTabletEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = MemorialTabletEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            tablet_type: isset($data['tablet_type']) ? $data['tablet_type'] : $existing->getTabletType(),
            registrant_buddhist_id: isset($data['registrant_buddhist_id']) ? $data['registrant_buddhist_id'] : $existing->getRegistrantBuddhistId(),
            subject_name: isset($data['subject_name']) ? $data['subject_name'] : $existing->getSubjectName(),
            dharma_name: isset($data['dharma_name']) ? $data['dharma_name'] : $existing->getDharmaName(),
            date_of_birth: isset($data['date_of_birth']) ? $data['date_of_birth'] : $existing->getDateOfBirth(),
            date_of_death: isset($data['date_of_death']) ? $data['date_of_death'] : $existing->getDateOfDeath(),
            relationship: isset($data['relationship']) ? $data['relationship'] : $existing->getRelationship(),
            location_in_hall: isset($data['location_in_hall']) ? $data['location_in_hall'] : $existing->getLocationInHall(),
            start_date: isset($data['start_date']) ? $data['start_date'] : $existing->getStartDate(),
            end_date: isset($data['end_date']) ? $data['end_date'] : $existing->getEndDate(),
            fee_donation_id: isset($data['fee_donation_id']) ? $data['fee_donation_id'] : $existing->getFeeDonationId(),
            status: isset($data['status']) ? $data['status'] : $existing->getStatus(),
            note: isset($data['note']) ? $data['note'] : $existing->getNote(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
