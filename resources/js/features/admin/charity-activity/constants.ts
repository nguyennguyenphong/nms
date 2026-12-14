import type {
    CharityActivitySortBy,
    CharityActivitySortDirection,
} from '@/features/admin/charity-activity/types';

export const DEFAULT_SORT_BY: CharityActivitySortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: CharityActivitySortDirection = 'desc';
export const DEFAULT_PER_PAGE = 10;

export const SORT_ACCESSOR_TO_QUERY: Record<string, CharityActivitySortBy> = {
    title: 'title',
    slug: 'slug',
    type: 'type',
    status: 'status',
    target_amount: 'targetAmount',
    raised_amount: 'raisedAmount',
    start_date: 'startDate',
    end_date: 'endDate',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

export const QUERY_TO_SORT_ACCESSOR: Record<CharityActivitySortBy, string> = {
    title: 'title',
    slug: 'slug',
    type: 'type',
    status: 'status',
    targetAmount: 'target_amount',
    raisedAmount: 'raised_amount',
    startDate: 'start_date',
    endDate: 'end_date',
    createdAt: 'created_at',
    updatedAt: 'updated_at',
};

export function isColumnAccessor(value: string): value is keyof typeof SORT_ACCESSOR_TO_QUERY {
    return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
}
