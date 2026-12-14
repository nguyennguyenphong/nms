<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleNotificationTemplate;

use App\Models\TempleNotificationTemplate as TempleNotificationTemplateModel;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\TempleNotificationTemplate\TempleNotificationTemplateService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleNotificationTemplate as TempleNotificationTemplateEntity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UpdateTempleNotificationTemplateUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleNotificationTemplateService $service,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(int $id, array $data): UpdateResult
    {
        $existing = $this->service->findById($id);
        $name = array_key_exists('name', $data)
            ? ($data['name'] !== null ? (string) $data['name'] : null)
            : $existing->getName();
        $model = TempleNotificationTemplateModel::query()->where('id', $id)->firstOrFail();
        $nameChanged = trim($existing->getName() ?? '') !== trim($name ?? '');
        $slugManuallyChanged = filled($data['slug'] ?? null)
            && Str::slug((string) $data['slug']) !== $existing->getSlug();

        if ($slugManuallyChanged) {
            $slug = generateSlug($model, (string) $data['slug']);
        } elseif ($nameChanged || empty($data['slug'] ?? null)) {
            $slug = generateSlug($model, $name);
        } else {
            $slug = $existing->getSlug();
        }
        $adminId = Auth::guard('admin')->id();
        $userId = $adminId !== null ? (int) $adminId : $this->resolveAuthId();

        $channel = array_key_exists('channel', $data)
            ? ($data['channel'] !== null ? (string) $data['channel'] : null)
            : $existing->getChannel();
        $subject = $channel === 'email'
            ? (array_key_exists('subject', $data) ? ($data['subject'] !== null ? (string) $data['subject'] : null) : $existing->getSubject())
            : null;
        $emailContent = $channel === 'email'
            ? (array_key_exists('email_content', $data) ? ($data['email_content'] !== null ? (string) $data['email_content'] : null) : $existing->getEmailContent())
            : null;
        $smsContent = $channel === 'sms'
            ? (array_key_exists('sms_content', $data) ? ($data['sms_content'] !== null ? (string) $data['sms_content'] : null) : $existing->getSmsContent())
            : null;
        $pushContent = $channel === 'push'
            ? (array_key_exists('push_content', $data) ? ($data['push_content'] !== null ? (string) $data['push_content'] : null) : $existing->getPushContent())
            : null;
        $inAppContent = $channel === 'in_app'
            ? (array_key_exists('in_app_content', $data) ? ($data['in_app_content'] !== null ? (string) $data['in_app_content'] : null) : $existing->getInAppContent())
            : null;

        $entity = TempleNotificationTemplateEntity::update(
            id: $existing->getId(),
            name: $name,
            description: array_key_exists('description', $data) ? ($data['description'] !== null ? (string) $data['description'] : null) : $existing->getDescription(),
            channel: $channel,
            subject: $subject,
            emailContent: $emailContent,
            smsContent: $smsContent,
            pushContent: $pushContent,
            inAppContent: $inAppContent,
            variables: array_key_exists('variables', $data) ? $data['variables'] : $existing->getVariables(),
            isActive: array_key_exists('is_active', $data) ? (bool) $data['is_active'] : $existing->getIsActive(),
            updatedBy: $userId,
            slug: $slug
        );

        return $this->service->update($id, $entity);
    }
}
