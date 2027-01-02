import type {
    CharityActivitySortBy,
    CharityActivitySortDirection,
} from '@/features/admin/charity-activity/types';

export const DEFAULT_SORT_BY: CharityActivitySortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: CharityActivitySortDirection = 'desc';
export const DEFAULT_PER_PAGE = 10;

export const SORT_ACCESSOR_TO_QUERY: Record<string, string> = {
    title: 'title',
    slug: 'slug',
    type: 'type',
    status: 'status',
    target_amount: 'targetAmount',
    targetAmount: 'targetAmount',
    raised_amount: 'raisedAmount',
    raisedAmount: 'raisedAmount',
    start_date: 'startDate',
    startDate: 'startDate',
    end_date: 'endDate',
    endDate: 'endDate',
    created_at: 'createdAt',
    createdAt: 'createdAt',
    updated_at: 'updatedAt',
    updatedAt: 'updatedAt',
};

export const QUERY_TO_SORT_ACCESSOR: Record<string, string> = {
    title: 'title',
    slug: 'slug',
    type: 'type',
    status: 'status',
    targetAmount: 'target_amount',
    target_amount: 'target_amount',
    raisedAmount: 'raised_amount',
    raised_amount: 'raised_amount',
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
): value is keyof typeof SORT_ACCESSOR_TO_QUERY {
    return Object.hasOwn(SORT_ACCESSOR_TO_QUERY, value);
}
