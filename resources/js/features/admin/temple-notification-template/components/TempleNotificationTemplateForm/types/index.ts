import type {
    SelectOption,
    TempleNotificationTemplate,
} from '@/features/admin/temple-notification-template/types';

export interface TempleNotificationTemplateFormData {
    name: string;
    slug: string;
    description: string;
    channel: string;
    subject: string;
    email_content: string;
    sms_content: string;
    push_content: string;
    in_app_content: string;
    variables: string[];
    is_active: boolean;
}

export interface TempleNotificationTemplateFormProps {
    item?: TempleNotificationTemplate;
    channels: SelectOption[];
    usedChannels: string[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}

export type TempleNotificationTemplateFormChange = <
    K extends keyof TempleNotificationTemplateFormData,
>(
    field: K,
    value: TempleNotificationTemplateFormData[K],
) => void;
