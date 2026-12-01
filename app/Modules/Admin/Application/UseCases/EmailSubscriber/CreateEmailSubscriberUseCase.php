<?php

namespace App\Modules\Admin\Application\UseCases\EmailSubscriber;

use App\Modules\Admin\Application\Services\EmailSubscriber\EmailSubscriberService;
use App\Modules\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;
use Illuminate\Support\Str;

class CreateEmailSubscriberUseCase
{
    protected EmailSubscriberService $service;

    public function __construct(EmailSubscriberService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): EmailSubscriberEntity
    {
        $entity = EmailSubscriberEntity::create(
            code: (string) Str::uuid7(),
            email: isset($data['email']) ? $data['email'] : null,
            name: isset($data['name']) ? $data['name'] : null,
            phone: isset($data['phone']) ? $data['phone'] : null,
            buddhist_id: isset($data['buddhist_id']) ? $data['buddhist_id'] : null,
            user_id: isset($data['user_id']) ? $data['user_id'] : null,
            subscription_type: isset($data['subscription_type']) ? $data['subscription_type'] : null,
            frequency: isset($data['frequency']) ? $data['frequency'] : null,
            status: isset($data['status']) ? $data['status'] : null,
            verification_token: isset($data['verification_token']) ? $data['verification_token'] : null,
            verified_at: isset($data['verified_at']) ? $data['verified_at'] : null,
            last_sent_at: isset($data['last_sent_at']) ? $data['last_sent_at'] : null,
            subscribed_at: isset($data['subscribed_at']) ? $data['subscribed_at'] : null,
            unsubscribed_at: isset($data['unsubscribed_at']) ? $data['unsubscribed_at'] : null
        );

        return $this->service->create($entity);
    }
}
