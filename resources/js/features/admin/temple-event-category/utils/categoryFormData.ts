import type {
    CategoryFormData,
    EventCategory,
} from '@/features/admin/temple-event-category/types';

export function getCategoryFormData(item?: EventCategory): CategoryFormData {
    return {
        event_category_name: item?.event_category_name ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        is_active: item?.is_active ?? true,
        display_order: item ? String(item.display_order) : '',
        version: item?.version,
    };
}

export function serializeCategoryFormData(data: CategoryFormData): Record<string, unknown> {
    const trimmedName = data.event_category_name.trim();
    const trimmedSlug = data.slug.trim();
    const trimmedDescription = data.description.trim();
    const parsedDisplayOrder = data.display_order.trim() !== '' ? Number(data.display_order) : null;

    return {
        event_category_name: trimmedName,
        slug: trimmedSlug !== '' ? trimmedSlug : null,
        description: trimmedDescription !== '' ? trimmedDescription : null,
        is_active: data.is_active,
        display_order: parsedDisplayOrder,
        ...(data.version !== undefined ? { version: data.version } : {}),
    };
}
