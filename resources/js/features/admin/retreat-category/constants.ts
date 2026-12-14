import type {
    RetreatCategoryColumnAccessor,
    RetreatCategorySortBy,
    RetreatCategorySortDirection,
} from '@/features/admin/retreat-category/types';

export const DEFAULT_SORT_BY: RetreatCategorySortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: RetreatCategorySortDirection = 'desc';
export const DEFAULT_PER_PAGE = 10;
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<RetreatCategoryColumnAccessor, RetreatCategorySortBy> = {
    retreat_category_name: 'retreatCategoryName',
    slug: 'slug',
    display_order: 'displayOrder',
    is_active: 'isActive',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

export const QUERY_TO_SORT_ACCESSOR: Record<string, RetreatCategoryColumnAccessor> = {
    retreatCategoryName: 'retreat_category_name',
    retreat_category_name: 'retreat_category_name',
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

export function isColumnAccessor(value: string): value is RetreatCategoryColumnAccessor {
    return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
}

export function buildRetreatCategoryActionUrls(indexUrl: string, id: number): {
    detailUrl: string;
    deleteConfirmationUrl: string;
} {
    const base = indexUrl.replace(/\/+$/, '');

    return {
        detailUrl: `${base}/${id}`,
        deleteConfirmationUrl: `${base}/${id}/delete`,
    };
}
