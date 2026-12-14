import type { TempleNotificationTemplateFormData } from '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/types';
import type { TempleNotificationTemplate } from '@/features/admin/temple-notification-template/types';

export function getTempleNotificationTemplateFormData(
    item?: TempleNotificationTemplate,
): TempleNotificationTemplateFormData {
    return {
        name: item?.name ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        channel: item?.channel ?? 'email',
        subject: item?.subject ?? '',
        email_content: item?.email_content ?? '',
        sms_content: item?.sms_content ?? '',
        push_content: item?.push_content ?? '',
        in_app_content: item?.in_app_content ?? '',
        variables: item?.variables ?? [],
        is_active: item?.is_active ?? true,
    };
}
