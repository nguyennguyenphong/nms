export type DonationFundColumnAccessor =
    | 'fund_name'
    | 'slug'
    | 'goal_amount'
    | 'raised_amount'
    | 'start_date'
    | 'end_date'
    | 'is_active'
    | 'display_order'
    | 'created_at'
    | 'updated_at';

export type DonationFundSortBy =
    | 'fundName'
    | 'slug'
    | 'goalAmount'
    | 'raisedAmount'
    | 'startDate'
    | 'endDate'
    | 'isActive'
    | 'displayOrder'
    | 'createdAt'
    | 'updatedAt';

export type DonationFundSortDirection = 'asc' | 'desc';

export interface DonationFundFilters {
    search: string | null;
    sortBy: DonationFundSortBy;
    sortDir: DonationFundSortDirection;
    perPage: number;
}

export interface DonationFundStats {
    total: number;
    active: number;
    hidden: number;
    deleted: number;
}

/**
 * Matches App\Modules\Admin\Presentation\ViewModels\DonationFund\DonationFundViewModel::toArray()
 */
export interface DonationFund {
    id: number;
    slug: string | null;
    fund_name: string;
    description: string | null;
    goal_amount: number | null;
    raised_amount: number;
    start_date: string | null;
    end_date: string | null;
    is_active: boolean;
    display_order: number;
    created_at: string | null;
    updated_at: string | null;
    created_at_formatted: string | null;
    updated_at_formatted: string | null;
    created_name: string | null;
    updated_name: string | null;
    detail_url: string | null;
    delete_url: string | null;
    delete_confirmation_url: string | null;
}

export interface RelatedDonationSummary {
    id: number;
    title: string;
}

export interface PaginatedData<T> {
    current_page: number;
    data: T[];
    from: number | null;
    last_page: number;
    per_page: number;
    to: number | null;
    total: number;
}

export interface DonationFundUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    delete?: string;
    deleteConfirmation?: string;
}

export interface FundFormData {
    fund_name: string;
    slug: string;
    description: string;
    goal_amount: string;
    raised_amount: string;
    start_date: string | null;
    end_date: string | null;
    display_order: string;
    is_active: boolean;
}

export interface FundFormProps {
    item?: DonationFund;
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}
