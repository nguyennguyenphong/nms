import type {
    EventCategoryColumnAccessor,
    EventCategorySortBy,
    EventCategorySortDirection,
} from '@/features/admin/temple-event-category/types';

export const DEFAULT_SORT_BY: EventCategorySortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: EventCategorySortDirection = 'desc';
export const DEFAULT_PER_PAGE = 10;
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<EventCategoryColumnAccessor, EventCategorySortBy> = {
    event_category_name: 'eventCategoryName',
    slug: 'slug',
    display_order: 'displayOrder',
    is_active: 'isActive',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

export const QUERY_TO_SORT_ACCESSOR: Record<string, EventCategoryColumnAccessor> = {
    eventCategoryName: 'event_category_name',
    event_category_name: 'event_category_name',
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

export function isColumnAccessor(value: string): value is EventCategoryColumnAccessor {
    return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
}

export function buildCategoryActionUrls(indexUrl: string, id: number): {
    detailUrl: string;
    deleteConfirmationUrl: string;
} {
    const base = indexUrl.replace(/\/+$/, '');

    return {
        detailUrl: `${base}/${id}`,
        deleteConfirmationUrl: `${base}/${id}/delete`,
    };
}
