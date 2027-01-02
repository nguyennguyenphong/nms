import type {
    DonationFundColumnAccessor,
    DonationFundSortBy,
    DonationFundSortDirection,
} from '@/features/admin/donation-fund/types';

export const DEFAULT_SORT_BY: DonationFundSortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: DonationFundSortDirection = 'desc';
export const DEFAULT_PER_PAGE = 10;
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<string, string> = {
    fund_name: 'fundName',
    fundName: 'fundName',
    slug: 'slug',
    goal_amount: 'goalAmount',
    goalAmount: 'goalAmount',
    raised_amount: 'raisedAmount',
    raisedAmount: 'raisedAmount',
    start_date: 'startDate',
    startDate: 'startDate',
    end_date: 'endDate',
    endDate: 'endDate',
    is_active: 'isActive',
    isActive: 'isActive',
    display_order: 'displayOrder',
    displayOrder: 'displayOrder',
    created_at: 'createdAt',
    createdAt: 'createdAt',
    updated_at: 'updatedAt',
    updatedAt: 'updatedAt',
};

export const QUERY_TO_SORT_ACCESSOR: Record<string, string> = {
    fundName: 'fund_name',
    fund_name: 'fund_name',
    slug: 'slug',
    goalAmount: 'goal_amount',
    goal_amount: 'goal_amount',
    raisedAmount: 'raised_amount',
    raised_amount: 'raised_amount',
    startDate: 'start_date',
    start_date: 'start_date',
    endDate: 'end_date',
    end_date: 'end_date',
    isActive: 'is_active',
    is_active: 'is_active',
    displayOrder: 'display_order',
    display_order: 'display_order',
    createdAt: 'created_at',
    created_at: 'created_at',
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
};

export function isColumnAccessor(
    value: string,
): value is DonationFundColumnAccessor {
    return Object.hasOwn(SORT_ACCESSOR_TO_QUERY, value);
}
