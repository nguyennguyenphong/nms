import type {
    CategoryFormData,
    NotificationCategory,
} from '@/features/admin/temple-notification-category/types';

export function getCategoryFormData(item?: NotificationCategory): CategoryFormData {
    return {
        notification_category_name: item?.notification_category_name ?? '',
        parent_id: item?.parent_id !== null && item?.parent_id !== undefined ? String(item.parent_id) : '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        is_active: item?.is_active ?? true,
        display_order: item ? String(item.display_order) : '',
        version: item?.version,
    };
}

export function serializeCategoryFormData(data: CategoryFormData): Record<string, unknown> {
    const trimmedName = data.notification_category_name.trim();
    const trimmedSlug = data.slug.trim();
    const trimmedDescription = data.description.trim();
    const parsedParentId = data.parent_id.trim() !== '' ? Number(data.parent_id) : null;
    const parsedDisplayOrder =
        data.display_order.trim() !== '' ? Number(data.display_order) : null;

    return {
        notification_category_name: trimmedName,
        parent_id: parsedParentId,
        slug: trimmedSlug !== '' ? trimmedSlug : null,
        description: trimmedDescription !== '' ? trimmedDescription : null,
        is_active: data.is_active,
        display_order: parsedDisplayOrder,
        ...(data.version !== undefined ? { version: data.version } : {}),
    };
}
