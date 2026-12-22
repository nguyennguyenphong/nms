import type {
    TempleWebAnnouncementFormOptions,
    TempleWebAnnouncementItem,
} from '@/features/admin/temple-web-announcements/types';

export interface TempleWebAnnouncementFormData {
    title: string;
    slug: string;
    summary: string;
    content: string;
    announcement_type: string;
    display_channel: string;
    audience_type: string;
    target_role_ids: string[];
    target_user_ids: string[];
    action_url: string;
    deep_link: string;
    payload: string;
    priority: string;
    status: string;
    publish_start: string;
    publish_end: string;
    is_pinned: boolean;
    auto_dispatch: boolean;
}

export interface TempleWebAnnouncementFormProps extends TempleWebAnnouncementFormOptions {
    item?: TempleWebAnnouncementItem;
    actionUrl: string;
    cancelUrl: string;
    audienceOptionsUrl: string;
    dispatchUrl?: string | null;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}

export interface AnnouncementSectionProps {
    data: TempleWebAnnouncementFormData;
    errors: Partial<Record<keyof TempleWebAnnouncementFormData, string>>;
    onChange: <K extends keyof TempleWebAnnouncementFormData>(
        field: K,
        value: TempleWebAnnouncementFormData[K],
    ) => void;
}
