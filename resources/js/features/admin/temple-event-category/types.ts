export type EventCategorySortBy =
    | 'eventCategoryName'
    | 'slug'
    | 'displayOrder'
    | 'isActive'
    | 'createdAt'
    | 'updatedAt';

export type EventCategoryColumnAccessor =
    | 'event_category_name'
    | 'slug'
    | 'display_order'
    | 'is_active'
    | 'created_at'
    | 'updated_at';

export type EventCategorySortDirection = 'asc' | 'desc';

export interface EventCategoryFilters {
    search: string | null;
    sortBy: EventCategorySortBy;
    sortDir: EventCategorySortDirection;
    perPage: number;
    page: number;
}

/**
 * Matches App\Modules\Admin\Presentation\ViewModels\TempleEventCategory\TempleEventCategoryViewModel::toArray()
 */
export interface EventCategory {
    id: number;
    slug: string | null;
    event_category_name: string;
    description: string | null;
    is_active: boolean;
    display_order: number;
    version: number;
    created_at: string | null;
    updated_at: string | null;
    creator_name: string | null;
    updater_name: string | null;
}

export interface RelatedEventSummary {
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

/**
 * Matches App\Modules\Admin\Presentation\Http\Requests\TempleEventCategory\TempleEventCategoryRequest
 */
export interface CategoryFormData {
    event_category_name: string;
    slug: string;
    description: string;
    is_active: boolean;
    display_order: string;
    version?: number;
}
