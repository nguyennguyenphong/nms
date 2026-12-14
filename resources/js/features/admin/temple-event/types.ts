export type TempleEventColumnAccessor =
    | 'title'
    | 'slug'
    | 'eventType'
    | 'startDate'
    | 'endDate'
    | 'status'
    | 'createdAt'
    | 'updatedAt';

export type TempleEventSortBy =
    | 'title'
    | 'slug'
    | 'status'
    | 'startDate'
    | 'endDate'
    | 'createdAt'
    | 'updatedAt';

export type TempleEventSortDirection = 'asc' | 'desc';

export interface EventTypeOption {
    value: string;
    label: string;
}

export interface TempleContact {
    contact_person: string;
    contact_phone: string;
    contact_email: string;
}

export interface EventStatusOption {
    value: string;
    label: string;
}

export interface TempleTagOption {
    id: number;
    name: string;
    slug: string;
}

export interface TempleEvent {
    id: number;
    event_category_id: number | null;
    category_name: string | null;
    category_url: string | null;
    title: string;
    slug: string | null;
    event_type: string | null;
    description: string | null;
    content: string | null;
    start_date: string | null;
    end_date: string | null;
    start_date_formatted?: string;
    end_date_formatted?: string;
    location: string | null;
    map_latitude: number | null;
    map_longitude: number | null;
    contact_person: string | null;
    contact_phone: string | null;
    contact_email: string | null;
    status: string;
    current_participants: number | number;
    max_participants: number | null;
    requires_registration: boolean;
    requires_approval: boolean;
    is_public: boolean;
    is_featured: boolean;
    is_breaking: boolean;
    is_repeated: boolean;
    allow_comment: boolean;
    allow_share: boolean;
    allow_download: boolean;
    allow_print: boolean;
    thumbnail: File | null;
    banner: File | null;
    meta_title: string | null;
    meta_slug: string | null;
    meta_description: string | null;
    meta_keywords: string[] | null;
    canonical_url: string | null;
    tags?: TempleTagOption[];
    tag_names?: string[];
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
    is_active: boolean;
}

export interface TempleEventFilters {
    search: string | null;
    sortBy: TempleEventSortBy;
    sortDir: TempleEventSortDirection;
    perPage: number;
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
