export type EventCategorySortBy =
    | 'event_category_name'
    | 'slug'
    | 'display_order'
    | 'is_active'
    | 'updated_at'
    | 'created_at';

export type EventCategorySortDirection = 'asc' | 'desc';

export interface EventCategoryFilters {
    search: string | null;
    sort_by: EventCategorySortBy;
    sort_dir: EventCategorySortDirection;
    per_page: number;
}

export interface EventCategory {
    id: number;
    slug: string | null;
    event_category_name: string;
    description: string | null;
    is_active: boolean;
    is_active_label: string;
    display_order: number;
    version: number;
    created_at_formatted: string;
    updated_at_formatted: string;
    created_name: string | null;
    updated_name: string | null;
    detail_url: string;
    delete_confirmation_url: string;
    delete_url: string;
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

export interface EventCategoryUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    delete?: string;
    deleteConfirmation?: string;
}

export interface CategoryFormProps {
    item?: EventCategory;
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}

export interface CategoryFormData {
    event_category_name: string;
    slug: string;
    description: string;
    is_active: boolean;
    display_order: string;
    version?: number;
}
