import type {
    DonationColumnAccessor,
    DonationSortBy,
    DonationSortDirection,
} from '@/features/admin/donation/types';

export const DEFAULT_SORT_BY: DonationSortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: DonationSortDirection = 'desc';
export const DEFAULT_PER_PAGE = 10;
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<
    DonationColumnAccessor,
    DonationSortBy
> = {
    id: 'id',
    donor_name: 'donorName',
    amount: 'amount',
    payment_method: 'paymentMethod',
    status: 'status',
    confirmed_at: 'confirmedAt',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

export const QUERY_TO_SORT_ACCESSOR: Record<string, DonationColumnAccessor> = {
    id: 'id',
    donorName: 'donor_name',
    donor_name: 'donor_name',
    amount: 'amount',
    paymentMethod: 'payment_method',
    payment_method: 'payment_method',
    status: 'status',
    confirmedAt: 'confirmed_at',
    confirmed_at: 'confirmed_at',
    createdAt: 'created_at',
    created_at: 'created_at',
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
};

export function isColumnAccessor(
    value: string,
): value is DonationColumnAccessor {
    return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
}

export function getDonationStatusBadgeColor(status: string): string {
    switch (status) {
        case 'confirmed':
            return 'teal';
        case 'failed':
            return 'red';
        case 'refunded':
        case 'cancelled':
            return 'gray';
        default:
            return 'yellow';
    }
}
