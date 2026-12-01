<?php

namespace App\Modules\Admin\Application\UseCases\PrayerRequest;

use App\Modules\Admin\Application\Services\PrayerRequest\PrayerRequestService;
use App\Modules\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;
use Illuminate\Support\Facades\Auth;

class UpdatePrayerRequestUseCase
{
    protected PrayerRequestService $service;

    public function __construct(PrayerRequestService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): PrayerRequestEntity
    {
        $existing = $this->service->findByCode($code);
        $entity = PrayerRequestEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            requester_buddhist_id: isset($data['requester_buddhist_id']) ? $data['requester_buddhist_id'] : $existing->getRequesterBuddhistId(),
            requester_name: isset($data['requester_name']) ? $data['requester_name'] : $existing->getRequesterName(),
            requester_phone: isset($data['requester_phone']) ? $data['requester_phone'] : $existing->getRequesterPhone(),
            requester_email: isset($data['requester_email']) ? $data['requester_email'] : $existing->getRequesterEmail(),
            request_type: isset($data['request_type']) ? $data['request_type'] : $existing->getRequestType(),
            content: isset($data['content']) ? $data['content'] : $existing->getContent(),
            is_public: isset($data['is_public']) ? $data['is_public'] : $existing->getIsPublic(),
            status: isset($data['status']) ? $data['status'] : $existing->getStatus(),
            scheduled_date: isset($data['scheduled_date']) ? $data['scheduled_date'] : $existing->getScheduledDate(),
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($entity);
    }
}
