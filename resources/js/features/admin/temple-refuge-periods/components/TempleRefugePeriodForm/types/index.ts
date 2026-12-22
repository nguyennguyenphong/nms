import type { TempleRefugePeriodRecord } from '@/features/admin/temple-refuge-periods/types';

export interface TempleRefugePeriodFormValues {
    title: string;
    slug: string;
    ceremony_date: string;
    registration_start_at: string;
    registration_end_at: string;
    max_participants: number | string;
    refuge_master: string;
    location: string;
    description: string;
    is_open: boolean;
    is_active: boolean;
}

export interface TempleRefugePeriodFormProps {
    item?: TempleRefugePeriodRecord;
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}
