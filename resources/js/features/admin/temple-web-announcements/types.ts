import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type { ResourcePaginatedData } from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface TempleWebAnnouncementItem {
    id: number;
    title: string;
    slug: string;
    summary: string | null;
    content: string;
    announcement_type: string;
    display_channel: string;
    audience_type: string;
    target_role_ids: string[];
    target_user_ids: string[];
    action_url: string | null;
    deep_link: string | null;
    payload: string;
    priority: string;
    is_pinned: boolean;
    auto_dispatch: boolean;
    dispatched_at: string | null;
    recipients_count: number;
    read_recipients_count: number;
    view_count: number;
    status: string;
    publish_start: string | null;
    publish_end: string | null;
    publish_start_input: string;
    publish_end_input: string;
    created_by: string | null;
    updated_by: string | null;
    created_at: string | null;
    updated_at: string | null;
    urls: {
        show: string;
        delete: string;
        dispatch: string;
    };
}

export interface TempleWebAnnouncementFilters extends BaseResourceFilters {
    status?: string;
    audienceType?: string;
    announcementType?: string;
}

export interface TempleWebAnnouncementStatsData {
    total: number;
    published: number;
    pinned: number;
    dispatched: number;
}

export interface TempleWebAnnouncementFormOptions {
    announcementTypeOptions: SelectOption[];
    displayChannelOptions: SelectOption[];
    audienceTypeOptions: SelectOption[];
    priorityOptions: SelectOption[];
    statusOptions: SelectOption[];
    roleOptions: SelectOption[];
    userOptions: SelectOption[];
}

export interface TempleWebAnnouncementIndexProps {
    items: ResourcePaginatedData<TempleWebAnnouncementItem>;
    filters: TempleWebAnnouncementFilters;
    stats: TempleWebAnnouncementStatsData;
    statusOptions: SelectOption[];
    audienceTypeOptions: SelectOption[];
    announcementTypeOptions: SelectOption[];
    urls: {
        index: string;
        create: string;
    };
}

export interface TempleWebAnnouncementCreateProps extends TempleWebAnnouncementFormOptions {
    urls: {
        index: string;
        store: string;
        audienceOptions: string;
    };
}

export interface TempleWebAnnouncementShowProps extends TempleWebAnnouncementFormOptions {
    item: TempleWebAnnouncementItem;
    urls: {
        index: string;
        update: string;
        dispatch: string;
        audienceOptions: string;
        deleteConfirmation: string;
    };
}
