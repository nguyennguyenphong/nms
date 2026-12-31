import type {
    DharmaVoiceCategoryColumnAccessor,
    DharmaVoiceCategorySortBy,
    DharmaVoiceCategorySortDirection,
} from '@/features/admin/dharma-voice-category/types';

export const DEFAULT_SORT_BY: DharmaVoiceCategorySortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: DharmaVoiceCategorySortDirection = 'desc';
export const DEFAULT_PER_PAGE = 10;
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<string, string> = {
    dharma_category_name: 'dharmaCategoryName',
    dharmaCategoryName: 'dharmaCategoryName',
    slug: 'slug',
    display_order: 'displayOrder',
    displayOrder: 'displayOrder',
    is_active: 'isActive',
    isActive: 'isActive',
    created_at: 'createdAt',
    createdAt: 'createdAt',
    updated_at: 'updatedAt',
    updatedAt: 'updatedAt',
};

export const QUERY_TO_SORT_ACCESSOR: Record<string, string> = {
    dharmaCategoryName: 'dharma_category_name',
    dharma_category_name: 'dharma_category_name',
    slug: 'slug',
    displayOrder: 'display_order',
    display_order: 'display_order',
    isActive: 'is_active',
    is_active: 'is_active',
    createdAt: 'created_at',
    created_at: 'created_at',
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
};

export function isColumnAccessor(
    value: string,
): value is DharmaVoiceCategoryColumnAccessor {
    return Object.hasOwn(SORT_ACCESSOR_TO_QUERY, value);
}

export function buildCategoryActionUrls(
    indexUrl: string,
    id: number,
): {
    detailUrl: string;
    deleteConfirmationUrl: string;
} {
    const base = indexUrl.replace(/\/+$/, '');

    return {
        detailUrl: `${base}/${id}`,
        deleteConfirmationUrl: `${base}/${id}/delete`,
    };
}
