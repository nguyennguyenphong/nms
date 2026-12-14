<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationTemplate;

use App\Models\TempleNotificationTemplate as TempleNotificationTemplateModel;
use App\Modules\Admin\Application\DTOs\TempleNotificationTemplate\CreateTempleNotificationTemplateDTO;
use App\Modules\Admin\Application\Services\TempleNotificationTemplate\TempleNotificationTemplateService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleNotificationTemplate as TempleNotificationTemplateEntity;
use Illuminate\Support\Facades\Auth;

class CreateTempleNotificationTemplateUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationTemplateService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleNotificationTemplateEntity
    {
        $adminId = Auth::guard('admin')->id();
        $userId = $adminId !== null ? (int) $adminId : $this->resolveAuthId();
        $dto = CreateTempleNotificationTemplateDTO::fromArray($data, $userId);
        $slug = $dto->slug !== null
            ? generateSlug(new TempleNotificationTemplateModel, $dto->slug)
            : generateSlug(new TempleNotificationTemplateModel, $dto->name);

        $channel = $dto->channel;
        $subject = $channel === 'email' ? $dto->subject : null;
        $emailContent = $channel === 'email' ? $dto->emailContent : null;
        $smsContent = $channel === 'sms' ? $dto->smsContent : null;
        $pushContent = $channel === 'push' ? $dto->pushContent : null;
        $inAppContent = $channel === 'in_app' ? $dto->inAppContent : null;

        $entity = TempleNotificationTemplateEntity::create(
            name: $dto->name,
            description: $dto->description,
            channel: $dto->channel,
            subject: $subject,
            emailContent: $emailContent,
            smsContent: $smsContent,
            pushContent: $pushContent,
            inAppContent: $inAppContent,
            variables: $dto->variables,
            isActive: $dto->isActive,
            createdBy: $dto->createdBy,
            updatedBy: $dto->updatedBy,
            slug: $slug
        );

        return $this->service->create($entity);
    }
}
