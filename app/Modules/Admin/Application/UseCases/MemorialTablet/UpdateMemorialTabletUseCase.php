<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\MemorialTablet;

use App\Modules\Admin\Application\Services\MemorialTablet\MemorialTabletService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\MemorialTablet as MemorialTabletEntity;

class UpdateMemorialTabletUseCase extends BaseUseCase
{
    public function __construct(
        protected MemorialTabletService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): MemorialTabletEntity
    {
        $existing = $this->service->findById($id);
        $entity = MemorialTabletEntity::update(
            id: $existing->getId(),
            tabletType: isset($data['tablet_type']) ? (string) $data['tablet_type'] : $existing->getTabletType(),
            registrantBuddhistId: isset($data['registrant_buddhist_id']) ? (int) $data['registrant_buddhist_id'] : $existing->getRegistrantBuddhistId(),
            subjectName: isset($data['subject_name']) ? (string) $data['subject_name'] : $existing->getSubjectName(),
            dharmaName: isset($data['dharma_name']) ? (string) $data['dharma_name'] : $existing->getDharmaName(),
            dateOfBirth: $data['date_of_birth'] ?? $existing->getDateOfBirth(),
            dateOfDeath: $data['date_of_death'] ?? $existing->getDateOfDeath(),
            relationship: isset($data['relationship']) ? (string) $data['relationship'] : $existing->getRelationship(),
            locationInHall: isset($data['location_in_hall']) ? (string) $data['location_in_hall'] : $existing->getLocationInHall(),
            startDate: $data['start_date'] ?? $existing->getStartDate(),
            endDate: $data['end_date'] ?? $existing->getEndDate(),
            feeDonationId: isset($data['fee_donation_id']) ? (int) $data['fee_donation_id'] : $existing->getFeeDonationId(),
            status: isset($data['status']) ? (string) $data['status'] : $existing->getStatus(),
            note: isset($data['note']) ? (string) $data['note'] : $existing->getNote(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
