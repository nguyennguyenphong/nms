import type {
    EmailSubscriberSortBy,
    EmailSubscriberSortDirection,
} from '@/features/admin/email-subscriber/types';

export const DEFAULT_PER_PAGE = 10;
export const DEFAULT_SORT_BY: EmailSubscriberSortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: EmailSubscriberSortDirection = 'desc';
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<string, EmailSubscriberSortBy> = {
    email: 'email',
    name: 'name',
    phone: 'phone',
    subscription_type: 'subscriptionType',
    subscriptionType: 'subscriptionType',
    frequency: 'frequency',
    locale: 'locale',
    status: 'status',
    subscribed_at: 'subscribedAt',
    subscribedAt: 'subscribedAt',
    verified_at: 'verifiedAt',
    verifiedAt: 'verifiedAt',
    last_sent_at: 'lastSentAt',
    lastSentAt: 'lastSentAt',
    unsubscribed_at: 'unsubscribedAt',
    unsubscribedAt: 'unsubscribedAt',
    created_at: 'createdAt',
    createdAt: 'createdAt',
    updated_at: 'updatedAt',
    updatedAt: 'updatedAt',
};

export const QUERY_TO_COLUMN_ACCESSOR: Record<EmailSubscriberSortBy, string> = {
    email: 'email',
    name: 'name',
    phone: 'phone',
    subscriptionType: 'subscription_type',
    frequency: 'frequency',
    locale: 'locale',
    status: 'status',
    subscribedAt: 'subscribed_at',
    verifiedAt: 'verified_at',
    lastSentAt: 'last_sent_at',
    unsubscribedAt: 'unsubscribed_at',
    createdAt: 'created_at',
    updatedAt: 'updated_at',
};
