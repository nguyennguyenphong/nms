import type {
    EmailSubscriberItem,
    SelectOption,
} from '@/features/admin/email-subscriber/types';

export interface EmailSubscriberFormData {
    email: string;
    name: string;
    phone: string;
    buddhist_id: string;
    user_id: string;
    subscription_type: string;
    subscribed_types: string[];
    frequency: string;
    status: string;
    locale: string;
}

export type EmailSubscriberFormChange = <K extends keyof EmailSubscriberFormData>(
    field: K,
    value: EmailSubscriberFormData[K],
) => void;

export interface EmailSubscriberFormProps {
    item?: EmailSubscriberItem | null;
    users: SelectOption[];
    buddhists: SelectOption[];
    subscriptionTypes: SelectOption[];
    contentSubscriptionTypes: SelectOption[];
    subscriptionFrequencies: SelectOption[];
    statuses: SelectOption[];
    locales: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    sendDigestUrl?: string;
    deleteConfirmationUrl?: string;
    searchUsersUrl?: string;
    searchBuddhistsUrl?: string;
}
