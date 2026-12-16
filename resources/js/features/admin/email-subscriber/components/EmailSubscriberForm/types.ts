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
    subscription_type: string[];
    frequency: string;
    status: string;
}

export type EmailSubscriberFormChange = <K extends keyof EmailSubscriberFormData>(
    field: K,
    value: EmailSubscriberFormData[K],
) => void;

export type EmailSubscriberFormBatchChange = (
    patch: Partial<EmailSubscriberFormData>,
) => void;

export interface EmailSubscriberFormProps {
    item?: EmailSubscriberItem | null;
    users: SelectOption[];
    buddhists: SelectOption[];
    subscriptionTypes: SelectOption[];
    subscriptionFrequencies: SelectOption[];
    statuses: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    previewDigestUrl?: string;
    sendDigestUrl?: string;
    deleteConfirmationUrl?: string;
    searchUsersUrl?: string;
    searchBuddhistsUrl?: string;
}
