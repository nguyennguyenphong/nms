import type { PageItem } from '@/features/admin/pages/types';

export interface PageFormData {
    title: string;
    slug: string;
    version: string;
    content: string;
    meta_title: string;
    meta_description: string;
    is_active: boolean;
    is_system: boolean;
}

export type PageFormChange = <K extends keyof PageFormData>(
    field: K,
    value: PageFormData[K],
) => void;

export interface PageFormProps {
    item?: PageItem | null;
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
}
