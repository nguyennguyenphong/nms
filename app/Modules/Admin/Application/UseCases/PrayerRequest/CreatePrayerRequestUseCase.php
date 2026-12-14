<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\PrayerRequest;

use App\Modules\Admin\Application\Services\PrayerRequest\PrayerRequestService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;

class CreatePrayerRequestUseCase extends BaseUseCase
{
    public function __construct(
        protected PrayerRequestService $service
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): PrayerRequestEntity
    {
        $authId = $this->resolveAuthId();

        $entity = PrayerRequestEntity::create(
            requesterBuddhistId: isset($data['requester_buddhist_id']) ? (int) $data['requester_buddhist_id'] : null,
            requesterName: isset($data['requester_name']) ? (string) $data['requester_name'] : null,
            requesterPhone: isset($data['requester_phone']) ? (string) $data['requester_phone'] : null,
            requesterEmail: isset($data['requester_email']) ? (string) $data['requester_email'] : null,
            requestType: isset($data['request_type']) ? (string) $data['request_type'] : null,
            content: isset($data['content']) ? (string) $data['content'] : null,
            isPublic: isset($data['is_public']) ? (bool) $data['is_public'] : null,
            status: isset($data['status']) ? (string) $data['status'] : null,
            scheduledDate: $data['scheduled_date'] ?? null,
            createdBy: $authId,
            updatedBy: $authId
        );

        return $this->service->create($entity);
    }
}
