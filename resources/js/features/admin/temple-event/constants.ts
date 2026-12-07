import type {
    TempleEventSortBy,
    TempleEventSortDirection,
} from '@/features/admin/temple-event/types';

export const DEFAULT_PER_PAGE = 10;
export const DEFAULT_SORT_BY: TempleEventSortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: TempleEventSortDirection = 'desc';

export const SORT_ACCESSOR_TO_QUERY: Record<string, TempleEventSortBy> = {
    title: 'title',
    slug: 'slug',
    event_type: 'eventType',
    eventType: 'eventType',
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
    eventType: 'event_type',
    startDate: 'start_date',
    endDate: 'end_date',
    status: 'status',
    createdAt: 'created_at',
    updatedAt: 'updated_at',
};
