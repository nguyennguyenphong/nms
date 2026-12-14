import type {
    TempleEventColumnAccessor,
    TempleEventSortBy,
    TempleEventSortDirection,
} from '@/features/admin/temple-event/types';

export const DEFAULT_PER_PAGE = 10;
export const DEFAULT_SORT_BY: TempleEventSortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: TempleEventSortDirection = 'desc';
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<string, TempleEventSortBy> = {
    title: 'title',
    slug: 'slug',
    start_date: 'startDate',
    startDate: 'startDate',
    end_date: 'endDate',
    endDate: 'endDate',
    status: 'status',
    created_at: 'createdAt',
    createdAt: 'createdAt',
    updated_at: 'updatedAt',
    updatedAt: 'updatedAt',
};

export const QUERY_TO_COLUMN_ACCESSOR: Record<TempleEventSortBy, string> = {
    title: 'title',
    slug: 'slug',
    startDate: 'start_date',
    endDate: 'end_date',
    status: 'status',
    createdAt: 'created_at',
    updatedAt: 'updated_at',
};

export function isColumnAccessor(
    value: string,
): value is TempleEventColumnAccessor {
    return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
}
