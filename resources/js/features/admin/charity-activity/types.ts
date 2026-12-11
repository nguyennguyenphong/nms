export type CharityActivitySortBy =
    | 'title'
    | 'slug'
    | 'type'
    | 'status'
    | 'targetAmount'
    | 'raisedAmount'
    | 'startDate'
    | 'endDate'
    | 'createdAt'
    | 'updatedAt';

export type CharityActivitySortDirection = 'asc' | 'desc';

export type CharityActivityStatus = 'planned' | 'ongoing' | 'completed' | 'cancelled';

export interface CharityActivityTagOption {
    id: number;
    name: string;
    slug: string;
}

export interface SelectOption {
    value: string;
    label: string;
}

export interface CharityActivityFilters {
    search: string | null;
    status: string | null;
    fund_id: number | null;
    sortBy: CharityActivitySortBy;
    sortDir: CharityActivitySortDirection;
    perPage: number;
}

export interface CharityActivity {
    id: number;
    fund_id: number | null;
    fund_name: string | null;
    fund_url: string | null;
    title: string;
    slug: string;
    description: string | null;
    content: string;
    type: string;
    type_label: string;
    address: string | null;
    target_amount: number | null;
    target_amount_formatted: string;
    raised_amount: number;
    raised_amount_formatted: string;
    start_date: string | null;
    end_date: string | null;
    start_date_formatted: string;
    end_date_formatted: string;
    status: CharityActivityStatus;
    status_label: string;
    status_badge: string;
    thumbnail: string | null;
    banner: string | null;
    version: number;
    content_setting: Record<string, unknown> | null;
    is_public: boolean;
    is_featured: boolean;
    is_breaking: boolean;
    is_repeated: boolean;
    allow_comment: boolean;
    allow_share: boolean;
    allow_download: boolean;
    allow_print: boolean;
    meta_title: string | null;
    meta_slug: string | null;
    meta_description: string | null;
    meta_keywords: string[] | string | null;
    canonical_url: string | null;
    tags?: CharityActivityTagOption[];
    tag_ids?: number[];
    tag_names?: string[];
    created_at: string;
    updated_at: string;
    created_at_formatted: string;
    updated_at_formatted: string;
    created_name: string;
    updated_name: string;
    detail_url: string;
    delete_confirmation_url: string;
    delete_url: string;
    export_pdf_url?: string | null;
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

export interface CharityActivityUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    deleteConfirmation?: string;
    delete?: string;
}
