import type { SelectOption, TempleMenuItem } from '@/features/admin/temple-menus/types';

export interface TempleMenuFormValues {
    [key: string]: string | number | boolean;
    title: string;
    title_vi: string;
    title_en: string;
    title_zh: string;
    slug: string;
    link: string;
    icon: string;
    guard_name: string;
    visibility: string;
    type: string;
    target: string;
    parent_id: string;
    display_order: number;
    is_active: boolean;
}

export interface TempleMenuFormProps {
    item?: TempleMenuItem;
    guardOptions: SelectOption[];
    visibilityOptions: SelectOption[];
    typeOptions: SelectOption[];
    targetOptions: SelectOption[];
    parentOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}
