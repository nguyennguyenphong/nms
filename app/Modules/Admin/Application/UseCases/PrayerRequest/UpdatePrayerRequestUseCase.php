<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PrayerRequest;

use App\Modules\Admin\Application\Services\PrayerRequest\PrayerRequestService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;

class UpdatePrayerRequestUseCase extends BaseUseCase
{
    public function __construct(
        protected PrayerRequestService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): PrayerRequestEntity
    {
        $existing = $this->service->findById($id);
        $entity = PrayerRequestEntity::update(
            id: $existing->getId(),
            requesterBuddhistId: isset($data['requester_buddhist_id']) ? (int) $data['requester_buddhist_id'] : $existing->getRequesterBuddhistId(),
            requesterName: isset($data['requester_name']) ? (string) $data['requester_name'] : $existing->getRequesterName(),
            requesterPhone: isset($data['requester_phone']) ? (string) $data['requester_phone'] : $existing->getRequesterPhone(),
            requesterEmail: isset($data['requester_email']) ? (string) $data['requester_email'] : $existing->getRequesterEmail(),
            requestType: isset($data['request_type']) ? (string) $data['request_type'] : $existing->getRequestType(),
            content: isset($data['content']) ? (string) $data['content'] : $existing->getContent(),
            isPublic: isset($data['is_public']) ? (bool) $data['is_public'] : $existing->getIsPublic(),
            status: isset($data['status']) ? (string) $data['status'] : $existing->getStatus(),
            scheduledDate: $data['scheduled_date'] ?? $existing->getScheduledDate(),
            updatedBy: $this->resolveAuthId()
        );

        return $this->service->update($entity);
    }
}
