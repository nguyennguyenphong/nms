import type {
    TempleEventColumnAccessor,
    TempleEventSortBy,
    TempleEventSortDirection,
} from '@/features/admin/temple-event/types';

export const DEFAULT_SORT_BY: TempleEventSortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: TempleEventSortDirection = 'desc';
export const DEFAULT_PER_PAGE = 10;
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<
    TempleEventColumnAccessor,
    TempleEventSortBy
> = {
    title: 'title',
    slug: 'slug',
    status: 'status',
    start_date: 'startDate',
    end_date: 'endDate',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

export const QUERY_TO_SORT_ACCESSOR: Record<string, TempleEventColumnAccessor> = {
    title: 'title',
    slug: 'slug',
    status: 'status',
    startDate: 'start_date',
    start_date: 'start_date',
    endDate: 'end_date',
    end_date: 'end_date',
    createdAt: 'created_at',
    created_at: 'created_at',
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
};

export function isColumnAccessor(
    value: string,
): value is TempleEventColumnAccessor {
    return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
}
