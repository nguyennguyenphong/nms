import type {
    GalleryCategoryColumnAccessor,
    GalleryCategorySortBy,
} from '@/features/admin/temple-gallery-category/types';

export {
    buildCategoryActionUrls,
    DEFAULT_PER_PAGE,
    DEFAULT_SORT_DIR,
    PER_PAGE_OPTIONS,
} from '@/features/admin/shared/category/constants';

export const DEFAULT_SORT_BY: GalleryCategorySortBy = 'updatedAt';

export const SORT_ACCESSOR_TO_QUERY: Record<
    GalleryCategoryColumnAccessor,
    GalleryCategorySortBy
> = {
    gallery_category_name: 'galleryCategoryName',
    parent_id: 'parentId',
    slug: 'slug',
    display_order: 'displayOrder',
    is_active: 'isActive',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

export const QUERY_TO_SORT_ACCESSOR: Record<string, GalleryCategoryColumnAccessor> = {
    galleryCategoryName: 'gallery_category_name',
    gallery_category_name: 'gallery_category_name',
    parentId: 'parent_id',
    parent_id: 'parent_id',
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

export function isColumnAccessor(value: string): value is GalleryCategoryColumnAccessor {
    return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
}
