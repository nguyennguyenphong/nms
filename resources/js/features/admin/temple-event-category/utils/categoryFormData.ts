import type { EventCategory } from '@/features/admin/temple-event-category/types';

export interface CategoryFormData {
    event_category_name: string;
    slug: string;
    description: string;
    is_active: boolean;
    display_order: string;
    version?: number;
}

export function getCategoryFormData(
    item?: EventCategory,
): CategoryFormData {
    return {
        event_category_name: item?.event_category_name ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        is_active: item?.is_active ?? true,
        display_order: item ? String(item.display_order) : '',
        version: item?.version,
    };
}
