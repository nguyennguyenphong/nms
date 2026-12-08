import type {
    NotificationCategoryColumnAccessor,
    NotificationCategorySortBy,
    NotificationCategorySortDirection,
} from '@/features/admin/temple-notification-category/types';

export const DEFAULT_SORT_BY: NotificationCategorySortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: NotificationCategorySortDirection = 'desc';
export const DEFAULT_PER_PAGE = 10;
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<
    NotificationCategoryColumnAccessor,
    NotificationCategorySortBy
> = {
    notification_category_name: 'notificationCategoryName',
    parent_id: 'parentId',
    slug: 'slug',
    display_order: 'displayOrder',
    is_active: 'isActive',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

export const QUERY_TO_SORT_ACCESSOR: Record<string, NotificationCategoryColumnAccessor> = {
    notificationCategoryName: 'notification_category_name',
    notification_category_name: 'notification_category_name',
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

export function isColumnAccessor(value: string): value is NotificationCategoryColumnAccessor {
    return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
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
