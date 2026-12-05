export interface EventCategoryLabels {
    index: number;
    admin_area: string;
    title: string;
    description: string;
    create: string;
    search: string;
    search_placeholder: string;
    reset: string;
    column_visibility: string;
    reset_columns: string;
    name: string;
    slug: string;
    display_order: string;
    status: string;
    updated_at: string;
    created_at: string;
    created_name: string;
    updated_name: string;
    actions: string;
    empty_title: string;
    empty_description: string;
    total: string;
    active_count: string;
    hidden_count: string;
    deleted_count: string;
    count_label: string;
    per_page: string;
    create_title: string;
    edit_title: string;
    form_description: string;
    form_section: string;
    name_placeholder: string;
    slug_placeholder: string;
    slug_help: string;
    description_label: string;
    description_placeholder: string;
    active_label: string;
    active_help: string;
    display_order_placeholder: string;
    save: string;
    cancel: string;
    edit: string;
    delete: string;
    delete_title: string;
    delete_description: string;
    delete_warning: string;
    delete_events: string;
    delete_empty: string;
    delete_confirm: string;
    delete_cancel: string;
    status_active: string;
    status_hidden: string;
    back_to_list: string;
    scroll_to_top: string;
}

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
