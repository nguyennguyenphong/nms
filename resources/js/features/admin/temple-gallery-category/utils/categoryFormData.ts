import type {
    CategoryFormData,
    GalleryCategory,
} from '@/features/admin/temple-gallery-category/types';

export function getCategoryFormData(item?: GalleryCategory): CategoryFormData {
    return {
        parent_id: item?.parent_id ? String(item.parent_id) : '',
        gallery_category_name: item?.gallery_category_name ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        cover_image: item?.cover_image ?? null,
        remove_cover_image: false,
        is_active: item?.is_active ?? true,
        display_order: item ? String(item.display_order) : '',
        version: item?.version,
    };
}

export function serializeCategoryFormData(data: CategoryFormData): Record<string, unknown> {
    const trimmedName = data.gallery_category_name.trim();
    const trimmedSlug = data.slug.trim();
    const trimmedDescription = data.description.trim();
    const parsedDisplayOrder = data.display_order.trim() !== '' ? Number(data.display_order) : null;

    return {
        parent_id: data.parent_id.trim() !== '' ? Number(data.parent_id) : null,
        gallery_category_name: trimmedName,
        slug: trimmedSlug !== '' ? trimmedSlug : null,
        description: trimmedDescription !== '' ? trimmedDescription : null,
        cover_image: data.cover_image,
        remove_cover_image: data.remove_cover_image,
        is_active: data.is_active,
        display_order: parsedDisplayOrder,
        ...(data.version !== undefined ? { version: data.version, _method: 'put' } : {}),
    };
}
