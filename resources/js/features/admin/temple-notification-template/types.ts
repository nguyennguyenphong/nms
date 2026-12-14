export type TemplateSortBy =
    | 'id'
    | 'name'
    | 'slug'
    | 'channel'
    | 'isActive'
    | 'createdAt'
    | 'updatedAt';

export type TemplateColumnAccessor =
    | 'id'
    | 'name'
    | 'slug'
    | 'channel'
    | 'is_active'
    | 'created_at'
    | 'updated_at';

export type TemplateSortDirection = 'asc' | 'desc';

export interface SelectOption {
    value: string;
    label: string;
}

export interface RelatedCampaignSummary {
    id: number;
    title: string;
}

export interface TempleNotificationTemplate {
    id: number;
    name: string;
    slug: string | null;
    description: string | null;
    channel: string;
    channel_label: string;
    subject: string | null;
    email_content: string | null;
    sms_content: string | null;
    push_content: string | null;
    in_app_content: string | null;
    variables: string[] | null;
    is_active: boolean;
    status_label: string;
    status_badge: string;
    deleted_at: string | null;
    created_at: string;
    updated_at: string;
    created_at_formatted: string;
    updated_at_formatted: string;
    created_by: number | null;
    updated_by: number | null;
    created_name: string | null;
    updated_name: string | null;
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

export interface TemplateFilters {
    search: string | null;
    channel: string | null;
    isActive: string | null;
    sortBy: TemplateSortBy;
    sortDir: TemplateSortDirection;
    perPage: number;
    page: number;
}

export interface TemplateUrls {
    index: string;
}
