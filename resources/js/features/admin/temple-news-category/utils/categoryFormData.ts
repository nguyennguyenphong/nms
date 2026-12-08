import type {
    CategoryFormData,
    NewsCategory,
} from '@/features/admin/temple-news-category/types';

export function getCategoryFormData(item?: NewsCategory): CategoryFormData {
    return {
        news_category_name: item?.news_category_name ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        is_active: item?.is_active ?? true,
        display_order: item ? String(item.display_order) : '',
        version: item?.version,
    };
}

export function serializeCategoryFormData(data: CategoryFormData): Record<string, unknown> {
    const trimmedName = data.news_category_name.trim();
    const trimmedSlug = data.slug.trim();
    const trimmedDescription = data.description.trim();
    const parsedDisplayOrder = data.display_order.trim() !== '' ? Number(data.display_order) : null;

    return {
        news_category_name: trimmedName,
        slug: trimmedSlug !== '' ? trimmedSlug : null,
        description: trimmedDescription !== '' ? trimmedDescription : null,
        is_active: data.is_active,
        display_order: parsedDisplayOrder,
        ...(data.version !== undefined ? { version: data.version } : {}),
    };
}
