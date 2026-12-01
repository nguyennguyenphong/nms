<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationTemplate;

use App\Models\TempleNotificationTemplate as TempleNotificationTemplateModel;
use App\Modules\Admin\Application\DTOs\TempleNotificationTemplate\CreateTempleNotificationTemplateDTO;
use App\Modules\Admin\Application\Services\TempleNotificationTemplate\TempleNotificationTemplateService;
use App\Modules\Admin\Domain\Entities\TempleNotificationTemplate as TempleNotificationTemplateEntity;
use Illuminate\Support\Facades\Auth;

class CreateTempleNotificationTemplateUseCase
{
    protected TempleNotificationTemplateService $service;

    public function __construct(TempleNotificationTemplateService $service)
    {
        $this->service = $service;
    }

    public function execute(array $data): TempleNotificationTemplateEntity
    {
        $userId = Auth::guard('admin')->id() ?? Auth::id();
        $dto = CreateTempleNotificationTemplateDTO::fromArray($data, $userId ? (int) $userId : null);
        $slug = $dto->slug !== null
            ? generate_unique_slug(new TempleNotificationTemplateModel, $dto->slug)
            : generate_unique_slug(new TempleNotificationTemplateModel, $dto->name);

        $channel = $dto->channel;
        $subject = $channel === 'email' ? $dto->subject : null;
        $emailContent = $channel === 'email' ? $dto->email_content : null;
        $smsContent = $channel === 'sms' ? $dto->sms_content : null;
        $pushContent = $channel === 'push' ? $dto->push_content : null;
        $inAppContent = $channel === 'in_app' ? $dto->in_app_content : null;

        $entity = TempleNotificationTemplateEntity::create(
            code: ! empty($data['code']) ? (string) $data['code'] : null,
            name: $dto->name,
            description: $dto->description,
            channel: $dto->channel,
            subject: $subject,
            email_content: $emailContent,
            sms_content: $smsContent,
            push_content: $pushContent,
            in_app_content: $inAppContent,
            variables: $dto->variables,
            is_active: (int) $dto->is_active,
            created_by: $dto->created_by,
            updated_by: $dto->updated_by,
            slug: $slug
        );

        return $this->service->create($entity);
    }
}
