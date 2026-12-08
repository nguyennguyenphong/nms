import type {
    CategoryFormData,
    ScriptureCategory,
} from '@/features/admin/temple-scripture-category/types';

export function getCategoryFormData(item?: ScriptureCategory): CategoryFormData {
    return {
        parent_id: item?.parent_id ? String(item.parent_id) : '',
        scripture_category_name: item?.scripture_category_name ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        is_active: item?.is_active ?? true,
        display_order: item ? String(item.display_order) : '',
        version: item?.version,
    };
}

export function serializeCategoryFormData(data: CategoryFormData): Record<string, unknown> {
    const trimmedName = data.scripture_category_name.trim();
    const trimmedSlug = data.slug.trim();
    const trimmedDescription = data.description.trim();
    const parsedParentId = data.parent_id.trim() !== '' ? Number(data.parent_id) : null;
    const parsedDisplayOrder = data.display_order.trim() !== '' ? Number(data.display_order) : null;

    return {
        parent_id: parsedParentId,
        scripture_category_name: trimmedName,
        slug: trimmedSlug !== '' ? trimmedSlug : null,
        description: trimmedDescription !== '' ? trimmedDescription : null,
        is_active: data.is_active,
        display_order: parsedDisplayOrder,
        ...(data.version !== undefined ? { version: data.version } : {}),
    };
}
