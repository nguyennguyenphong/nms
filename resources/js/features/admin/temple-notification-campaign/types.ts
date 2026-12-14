export type CampaignSortBy =
    | 'id'
    | 'title'
    | 'channel'
    | 'targetType'
    | 'scheduleType'
    | 'scheduledAt'
    | 'sentAt'
    | 'status'
    | 'createdAt'
    | 'updatedAt';

export type CampaignColumnAccessor =
    | 'id'
    | 'title'
    | 'channel'
    | 'target_type'
    | 'schedule_type'
    | 'scheduled_at'
    | 'sent_at'
    | 'status'
    | 'created_at'
    | 'updated_at';

export type CampaignSortDirection = 'asc' | 'desc';

export interface SelectOption {
    value: string;
    label: string;
}

export interface CampaignCategoryOption {
    id: number;
    notification_category_name: string;
    is_active: boolean;
}

export interface CampaignTemplateOption {
    id: number;
    name: string;
    channel: string;
    subject: string | null;
    is_active: boolean;
}

export interface CampaignSegmentFilter {
    subscription_type?: string | null;
    frequency?: string | null;
    buddhist_only?: boolean | null;
}

export interface TempleNotificationCampaign {
    id: number;
    notification_category_id: number;
    template_id: number;
    title: string;
    slug: string | null;
    description: string | null;
    channel: string;
    channel_label: string;
    target_type: string;
    target_type_label: string;
    segment_filter: CampaignSegmentFilter | null;
    recipient_count: number;
    sent_count: number;
    delivered_count: number;
    failed_count: number;
    opened_count: number;
    clicked_count: number;
    schedule_type: string;
    schedule_type_label: string;
    scheduled_at: string | null;
    scheduled_at_formatted: string | null;
    recurrence_pattern: string | null;
    status: string;
    status_label: string;
    status_badge: string;
    version: number;
    sent_at: string | null;
    sent_at_formatted: string | null;
    deleted_at: string | null;
    created_at: string;
    updated_at: string;
    created_at_formatted: string;
    updated_at_formatted: string;
    created_by: string | null;
    updated_by: string | null;
    created_name: string | null;
    updated_name: string | null;
    category_name: string | null;
    template_title: string | null;
    detail_url: string;
    delete_confirmation_url: string;
    delete_url: string;
}

export interface PaginatedData<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
}

export interface CampaignFilters {
    search: string | null;
    categoryId: string | null;
    status: string | null;
    sortBy: CampaignSortBy;
    sortDir: CampaignSortDirection;
    perPage: number;
    page: number;
}

export interface CampaignUrls {
    index: string;
}
