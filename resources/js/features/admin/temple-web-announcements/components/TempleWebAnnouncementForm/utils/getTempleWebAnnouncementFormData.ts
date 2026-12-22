import type { TempleWebAnnouncementFormData } from '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm/types';
import type { TempleWebAnnouncementItem } from '@/features/admin/temple-web-announcements/types';

export function getTempleWebAnnouncementFormData(
    item?: TempleWebAnnouncementItem,
): TempleWebAnnouncementFormData {
    return {
        title: item?.title ?? '',
        slug: item?.slug ?? '',
        summary: item?.summary ?? '',
        content: item?.content ?? '',
        announcement_type: item?.announcement_type ?? 'general',
        display_channel: item?.display_channel ?? 'all',
        audience_type: item?.audience_type ?? 'all',
        target_role_ids: item?.target_role_ids ?? [],
        target_user_ids: item?.target_user_ids ?? [],
        action_url: item?.action_url ?? '',
        deep_link: item?.deep_link ?? '',
        payload: item?.payload ?? '',
        priority: item?.priority ?? 'normal',
        status: item?.status ?? 'draft',
        publish_start: item?.publish_start_input ?? '',
        publish_end: item?.publish_end_input ?? '',
        is_pinned: item ? Boolean(item.is_pinned) : false,
        auto_dispatch: item ? Boolean(item.auto_dispatch) : true,
    };
}
