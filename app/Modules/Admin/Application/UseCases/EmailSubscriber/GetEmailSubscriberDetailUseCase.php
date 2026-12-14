<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\EmailSubscriber;

use App\Modules\Admin\Application\Services\EmailSubscriber\EmailSubscriberService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\EmailSubscriber as EmailSubscriberEntity;

class GetEmailSubscriberDetailUseCase extends BaseUseCase
{
    public function __construct(protected EmailSubscriberService $service) {}

    public function execute(int $id): EmailSubscriberEntity
    {
        return $this->service->findById($id);
    }
}
