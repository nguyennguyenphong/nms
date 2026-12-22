import type { TempleTagItem } from '@/features/admin/temple-tags/types';

export interface TempleTagFormValues {
    name: string;
    slug: string;
}

export interface TempleTagFormProps {
    item?: TempleTagItem;
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}
