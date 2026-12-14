<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\MemorialTablet;

use App\Modules\Admin\Application\Services\MemorialTablet\MemorialTabletService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\MemorialTablet as MemorialTabletEntity;

class CreateMemorialTabletUseCase extends BaseUseCase
{
    public function __construct(
        protected MemorialTabletService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): MemorialTabletEntity
    {
        $authId = $this->resolveAuthId();

        $entity = MemorialTabletEntity::create(
            tabletType: isset($data['tablet_type']) ? (string) $data['tablet_type'] : null,
            registrantBuddhistId: isset($data['registrant_buddhist_id']) ? (int) $data['registrant_buddhist_id'] : null,
            subjectName: isset($data['subject_name']) ? (string) $data['subject_name'] : null,
            dharmaName: isset($data['dharma_name']) ? (string) $data['dharma_name'] : null,
            dateOfBirth: $data['date_of_birth'] ?? null,
            dateOfDeath: $data['date_of_death'] ?? null,
            relationship: isset($data['relationship']) ? (string) $data['relationship'] : null,
            locationInHall: isset($data['location_in_hall']) ? (string) $data['location_in_hall'] : null,
            startDate: $data['start_date'] ?? null,
            endDate: $data['end_date'] ?? null,
            feeDonationId: isset($data['fee_donation_id']) ? (int) $data['fee_donation_id'] : null,
            status: isset($data['status']) ? (string) $data['status'] : null,
            note: isset($data['note']) ? (string) $data['note'] : null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
