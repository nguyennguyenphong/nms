<?php

namespace App\Modules\Admin\Application\UseCases\PrayerRequest;

use App\Modules\Admin\Application\Services\PrayerRequest\PrayerRequestService;
use App\Modules\Admin\Domain\Entities\PrayerRequest as PrayerRequestEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreatePrayerRequestUseCase
{
    protected PrayerRequestService $service;

    public function __construct(PrayerRequestService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): PrayerRequestEntity
    {
        $entity = PrayerRequestEntity::create(
            code: (string) Str::uuid7(),
            requester_buddhist_id: isset($data['requester_buddhist_id']) ? $data['requester_buddhist_id'] : null,
            requester_name: isset($data['requester_name']) ? $data['requester_name'] : null,
            requester_phone: isset($data['requester_phone']) ? $data['requester_phone'] : null,
            requester_email: isset($data['requester_email']) ? $data['requester_email'] : null,
            request_type: isset($data['request_type']) ? $data['request_type'] : null,
            content: isset($data['content']) ? $data['content'] : null,
            is_public: isset($data['is_public']) ? $data['is_public'] : null,
            status: isset($data['status']) ? $data['status'] : null,
            scheduled_date: isset($data['scheduled_date']) ? $data['scheduled_date'] : null,
            created_by: Auth::id() ? (int) Auth::id() : null,
            updated_by: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($entity);
    }
}
