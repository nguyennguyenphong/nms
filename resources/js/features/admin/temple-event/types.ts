export type TempleEventSortBy =
    | 'title'
    | 'slug'
    | 'status'
    | 'start_date'
    | 'end_date'
    | 'created_at'
    | 'updated_at';

export type TempleEventSortDirection = 'asc' | 'desc';

export interface EventTypeOption {
    value: string;
    label: string;
}

export interface TempleEvent {
    id: number;
    event_category_id: number | null;
    category_name?: string | null;
    title: string;
    slug: string | null;
    description: string | null;
    content: string | null;
    event_type: string | null;
    location: string | null;
    start_date: string | null;
    end_date: string | null;
    max_participants: number | null;
    current_participants: number | null;
    status: string;
    contact_person: string | null;
    contact_phone: string | null;
    contact_email: string | null;
    thumbnail: string | null;
    banner: string | null;
    version: number;
    created_name: string | null;
    updated_name: string | null;
    created_at_formatted: string;
    updated_at_formatted: string;
    detail_url: string;
    delete_confirmation_url: string;
    delete_url: string;
}

export interface TempleEventCategoryOption {
    id: number;
    event_category_name: string;
}

export interface TempleEventFilters {
    search: string | null;
    sort_by: TempleEventSortBy;
    sort_dir: TempleEventSortDirection;
    per_page: number;
    page: number;
}

export interface TempleEventUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    deleteConfirmation?: string;
    delete?: string;
}

export interface PaginatedData<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
}
