export interface EmailSubscriberItem {
    id: number;
    email: string;
    name: string | null;
    phone: string | null;
    buddhist_id: number | null;
    user_id: number | null;
    subscription_type: string;
    frequency: string;
    status: string;
    verified_at: string | null;
    last_sent_at: string | null;
    subscribed_at: string | null;
    unsubscribed_at: string | null;
    deleted_at: string | null;
    created_at: string | null;
    updated_at: string | null;
    created_by: number | null;
    updated_by: number | null;
    created_name: string | null;
    updated_name: string | null;
    detail_url: string;
    delete_confirmation_url: string;
    delete_url: string;
}

export type EmailSubscriberSortBy =
    | 'email'
    | 'name'
    | 'phone'
    | 'subscriptionType'
    | 'frequency'
    | 'status'
    | 'subscribedAt'
    | 'verifiedAt'
    | 'lastSentAt'
    | 'unsubscribedAt'
    | 'createdAt'
    | 'updatedAt';

export type EmailSubscriberSortDirection = 'asc' | 'desc';

export interface SelectOption {
    value: string;
    label: string;
    email?: string | null;
    phone?: string | null;
    name?: string | null;
    buddhist_id?: string | null;
    buddhist_label?: string | null;
}

export interface EmailSubscriberFilters {
    search?: string | null;
    sortBy?: EmailSubscriberSortBy;
    sortDir?: EmailSubscriberSortDirection;
    perPage?: number;
    page?: number;
}

export interface EmailSubscriberUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    previewDigest?: string;
    sendDigest?: string;
    deleteConfirmation?: string;
    delete?: string;
    searchUsers?: string;
    searchBuddhists?: string;
}

export interface PaginatedData<T> {
    data: T[];
    current_page: number;
    per_page: number;
    total: number;
    last_page: number;
}

export interface EmailSubscriberIndexPageProps {
    subscribers: PaginatedData<EmailSubscriberItem>;
    totalRecords: number;
    totalActive: number;
    totalPending: number;
    totalUnsubscribed: number;
    totalDeleted: number;
    filters: EmailSubscriberFilters;
    urls: EmailSubscriberUrls;
}
