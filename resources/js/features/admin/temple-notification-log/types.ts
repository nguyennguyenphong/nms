export type LogSortBy =
    | 'id'
    | 'channel'
    | 'status'
    | 'sentAt'
    | 'deliveredAt'
    | 'openedAt'
    | 'clickedAt'
    | 'createdAt'
    | 'updatedAt';

export type LogColumnAccessor =
    | 'id'
    | 'channel'
    | 'status'
    | 'sent_at'
    | 'delivered_at'
    | 'opened_at'
    | 'clicked_at'
    | 'created_at'
    | 'updated_at';

export type LogSortDirection = 'asc' | 'desc';

export interface TempleNotificationLog {
    id: number;
    campaign_id: number;
    campaign_title: string | null;
    campaign_url: string | null;
    subscriber_id: number;
    recipient_email: string | null;
    recipient_phone: string | null;
    channel: string;
    channel_label: string;
    subject: string | null;
    content: string | null;
    status: string;
    status_label: string;
    error_message: string | null;
    provider: string | null;
    provider_message_id: string | null;
    sent_at: string | null;
    delivered_at: string | null;
    opened_at: string | null;
    clicked_at: string | null;
    created_at: string | null;
    updated_at: string | null;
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

export interface LogFilters {
    search: string | null;
    sortBy: LogSortBy;
    sortDir: LogSortDirection;
    perPage: number;
    page: number;
}

export interface LogUrls {
    index: string;
}
