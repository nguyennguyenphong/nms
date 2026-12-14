<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\EmailSubscriber;

use App\Modules\Admin\Application\Services\EmailSubscriber\EmailSubscriberService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;
use Carbon\Carbon;

class CreateEmailSubscriberUseCase extends BaseUseCase
{
    public function __construct(protected EmailSubscriberService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): EmailSubscriberEntity
    {
        $entity = EmailSubscriberEntity::create(
            email: isset($data['email']) ? (string) $data['email'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            phone: isset($data['phone']) ? (string) $data['phone'] : null,
            buddhistId: isset($data['buddhist_id']) ? (int) $data['buddhist_id'] : null,
            userId: isset($data['user_id']) ? (int) $data['user_id'] : null,
            subscriptionType: isset($data['subscription_type']) ? (string) $data['subscription_type'] : null,
            frequency: isset($data['frequency']) ? (string) $data['frequency'] : null,
            status: isset($data['status']) ? (string) $data['status'] : null,
            verificationToken: isset($data['verification_token']) ? (string) $data['verification_token'] : null,
            verifiedAt: isset($data['verified_at']) ? ($data['verified_at'] instanceof Carbon ? $data['verified_at'] : Carbon::parse((string) $data['verified_at'])) : null,
            lastSentAt: isset($data['last_sent_at']) ? ($data['last_sent_at'] instanceof Carbon ? $data['last_sent_at'] : Carbon::parse((string) $data['last_sent_at'])) : null,
            subscribedAt: isset($data['subscribed_at']) ? ($data['subscribed_at'] instanceof Carbon ? $data['subscribed_at'] : Carbon::parse((string) $data['subscribed_at'])) : null,
            unsubscribedAt: isset($data['unsubscribed_at']) ? ($data['unsubscribed_at'] instanceof Carbon ? $data['unsubscribed_at'] : Carbon::parse((string) $data['unsubscribed_at'])) : null
        );

        return $this->service->create($entity);
    }
}
