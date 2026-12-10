import type {
    RetreatCategory,
    RetreatCategoryFormData,
} from '@/features/admin/retreat-category/types';

export function getRetreatCategoryFormData(item?: RetreatCategory): RetreatCategoryFormData {
    return {
        retreat_category_name: item?.retreat_category_name ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        is_active: item?.is_active ?? true,
        display_order: item ? String(item.display_order) : '',
        version: item?.version,
    };
}
