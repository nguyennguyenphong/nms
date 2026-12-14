import type { TempleNotificationCampaignFormData } from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/types';
import type { TempleNotificationCampaign } from '@/features/admin/temple-notification-campaign/types';

export function getTempleNotificationCampaignFormData(
    item?: TempleNotificationCampaign,
): TempleNotificationCampaignFormData {
    return {
        notification_category_id: item ? String(item.notification_category_id) : '',
        template_id: item ? String(item.template_id) : '',
        title: item?.title ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        channel: item?.channel ?? '',
        target_type: item?.target_type ?? 'none',
        segment_filter: {
            subscription_type: item?.segment_filter?.subscription_type ?? '',
            frequency: item?.segment_filter?.frequency ?? '',
            buddhist_only: Boolean(item?.segment_filter?.buddhist_only ?? false),
        },
        schedule_type: item?.schedule_type ?? 'immediate',
        scheduled_at: item?.scheduled_at ?? '',
        recurrence_pattern: item?.recurrence_pattern ?? '',
        status: item?.status ?? 'draft',
        version: item?.version ?? 1,
    };
}
