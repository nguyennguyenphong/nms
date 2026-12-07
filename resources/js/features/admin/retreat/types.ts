import type { RetreatCategory } from '@/features/admin/retreat-category/types';

export type RetreatSortBy =
    | 'retreatName'
    | 'slug'
    | 'startTime'
    | 'endTime'
    | 'maxParticipants'
    | 'feeAmount'
    | 'status'
    | 'createdAt'
    | 'updatedAt';

export type RetreatColumnAccessor =
    | 'retreat_name'
    | 'slug'
    | 'start_time'
    | 'end_time'
    | 'max_participants'
    | 'fee_amount'
    | 'status'
    | 'created_at'
    | 'updated_at';

export type RetreatSortDirection = 'asc' | 'desc';

export interface RetreatFilters {
    search: string | null;
    sortBy: RetreatSortBy;
    sortDir: RetreatSortDirection;
    perPage: number;
    page: number;
}

export interface SelectOption {
    value: string;
    label: string;
}

export interface Retreat {
    id: number;
    retreat_category_id: number;
    category_name: string | null;
    category_id: number | null;
    category_url: string | null;
    retreat_name: string;
    slug: string;
    description: string | null;
    content: string;
    start_time: string;
    end_time: string;
    start_time_formatted: string;
    end_time_formatted: string;
    max_participants: number | null;
    current_participants: number;
    fee_amount: number;
    status: string;
    status_label: string;
    status_badge: string;
    thumbnail: string | null;
    banner: string | null;
    avatar: string | null;
    version: number;
    created_name: string | null;
    updated_name: string | null;
    created_at: string;
    updated_at: string;
    created_at_formatted: string;
    updated_at_formatted: string;
    detail_url: string | null;
    delete_confirmation_url: string | null;
    delete_url: string | null;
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

export interface RetreatUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    delete?: string;
    deleteConfirmation?: string;
}

export interface RetreatFormData {
    retreat_category_id: string;
    retreat_name: string;
    slug: string;
    description: string;
    content: string;
    start_time: string;
    end_time: string;
    max_participants: number | string | null;
    current_participants: number;
    fee_amount: number | string;
    status: string;
    thumbnail: File | string | null;
    banner: File | string | null;
    avatar: File | string | null;
    remove_thumbnail: boolean;
    remove_banner: boolean;
    remove_avatar: boolean;
    version?: number;
}

export interface RetreatFormProps {
    item?: Retreat;
    categories: RetreatCategory[];
    retreatStatuses: SelectOption[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}

export type RetreatFormChange = <K extends keyof RetreatFormData>(
    field: K,
    value: RetreatFormData[K],
) => void;
