<?php

namespace App\Modules\Admin\Application\UseCases\MemorialTablet;

use App\Modules\Admin\Application\Services\MemorialTablet\MemorialTabletService;
use App\Modules\Admin\Domain\Entities\MemorialTablet as MemorialTabletEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateMemorialTabletUseCase
{
    protected MemorialTabletService $service;

    public function __construct(MemorialTabletService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): MemorialTabletEntity
    {
        $entity = MemorialTabletEntity::create(
            code: (string) Str::uuid7(),
            tablet_type: isset($data['tablet_type']) ? $data['tablet_type'] : null,
            registrant_buddhist_id: isset($data['registrant_buddhist_id']) ? $data['registrant_buddhist_id'] : null,
            subject_name: isset($data['subject_name']) ? $data['subject_name'] : null,
            dharma_name: isset($data['dharma_name']) ? $data['dharma_name'] : null,
            date_of_birth: isset($data['date_of_birth']) ? $data['date_of_birth'] : null,
            date_of_death: isset($data['date_of_death']) ? $data['date_of_death'] : null,
            relationship: isset($data['relationship']) ? $data['relationship'] : null,
            location_in_hall: isset($data['location_in_hall']) ? $data['location_in_hall'] : null,
            start_date: isset($data['start_date']) ? $data['start_date'] : null,
            end_date: isset($data['end_date']) ? $data['end_date'] : null,
            fee_donation_id: isset($data['fee_donation_id']) ? $data['fee_donation_id'] : null,
            status: isset($data['status']) ? $data['status'] : null,
            note: isset($data['note']) ? $data['note'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
