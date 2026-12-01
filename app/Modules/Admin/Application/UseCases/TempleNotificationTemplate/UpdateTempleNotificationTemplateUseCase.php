<?php

namespace App\Modules\Admin\Application\UseCases\TempleNotificationTemplate;

use App\Models\TempleNotificationTemplate as TempleNotificationTemplateModel;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\TempleNotificationTemplate\TempleNotificationTemplateService;
use App\Modules\Admin\Domain\Entities\TempleNotificationTemplate as TempleNotificationTemplateEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UpdateTempleNotificationTemplateUseCase
{
    protected TempleNotificationTemplateService $service;

    public function __construct(TempleNotificationTemplateService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code, array $data): UpdateResult
    {
        $existing = $this->service->findByCode($code);
        $name = array_key_exists('name', $data) ? $data['name'] : $existing->getName();
        $model = TempleNotificationTemplateModel::query()->where('code', $code)->firstOrFail();
        $nameChanged = trim($existing->getName() ?? '') !== trim($name ?? '');
        $slugManuallyChanged = filled($data['slug'] ?? null)
            && Str::slug($data['slug']) !== $existing->getSlug();

        if ($slugManuallyChanged) {
            $slug = generate_unique_slug($model, $data['slug']);
        } elseif ($nameChanged || empty($data['slug'] ?? null)) {
            $slug = generate_unique_slug($model, $name);
        } else {
            $slug = $existing->getSlug();
        }
        $userId = Auth::guard('admin')->id() ?? Auth::id();

        $channel = array_key_exists('channel', $data) ? $data['channel'] : $existing->getChannel();
        $subject = $channel === 'email' ? (array_key_exists('subject', $data) ? $data['subject'] : $existing->getSubject()) : null;
        $emailContent = $channel === 'email' ? (array_key_exists('email_content', $data) ? $data['email_content'] : $existing->getEmailContent()) : null;
        $smsContent = $channel === 'sms' ? (array_key_exists('sms_content', $data) ? $data['sms_content'] : $existing->getSmsContent()) : null;
        $pushContent = $channel === 'push' ? (array_key_exists('push_content', $data) ? $data['push_content'] : $existing->getPushContent()) : null;
        $inAppContent = $channel === 'in_app' ? (array_key_exists('in_app_content', $data) ? $data['in_app_content'] : $existing->getInAppContent()) : null;

        $entity = TempleNotificationTemplateEntity::update(
            id: $existing->getId(),
            code: $existing->getCode(),
            name: $name,
            description: array_key_exists('description', $data) ? $data['description'] : $existing->getDescription(),
            channel: $channel,
            subject: $subject,
            email_content: $emailContent,
            sms_content: $smsContent,
            push_content: $pushContent,
            in_app_content: $inAppContent,
            variables: array_key_exists('variables', $data) ? $data['variables'] : $existing->getVariables(),
            is_active: array_key_exists('is_active', $data) ? (int) $data['is_active'] : $existing->getIsActive(),
            updated_by: $userId ? (int) $userId : null,
            slug: $slug
        );

        return $this->service->update($code, $entity);
    }
}
