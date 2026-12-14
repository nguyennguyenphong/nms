import type {
    CampaignCategoryOption,
    CampaignTemplateOption,
    SelectOption,
    TempleNotificationCampaign,
} from '@/features/admin/temple-notification-campaign/types';

export interface TempleNotificationCampaignFormData {
    notification_category_id: string;
    template_id: string;
    title: string;
    slug: string;
    description: string;
    channel: string;
    target_type: string;
    segment_filter: {
        subscription_type: string;
        frequency: string;
        buddhist_only: boolean;
    };
    schedule_type: string;
    scheduled_at: string;
    recurrence_pattern: string;
    status: string;
    version: number;
}

export interface TempleNotificationCampaignFormProps {
    item?: TempleNotificationCampaign;
    categories: CampaignCategoryOption[];
    templates: CampaignTemplateOption[];
    statuses: SelectOption[];
    channels: SelectOption[];
    targetTypes: SelectOption[];
    scheduleTypes: SelectOption[];
    subscriptionTypes: SelectOption[];
    subscriptionFrequencies: SelectOption[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}

export type TempleNotificationCampaignFormChange = <
    K extends keyof TempleNotificationCampaignFormData,
>(
    field: K,
    value: TempleNotificationCampaignFormData[K],
) => void;
