export type EventCategorySortBy =
    | 'eventCategoryName'
    | 'slug'
    | 'displayOrder'
    | 'isActive'
    | 'createdAt'
    | 'updatedAt';

export type EventCategorySortDirection = 'asc' | 'desc';

export interface EventCategoryFilters {
    search: string | null;
    sortBy: EventCategorySortBy;
    sortDir: EventCategorySortDirection;
    perPage: number;
}

export interface EventCategory {
    id: number;
    slug: string;
    eventCategoryName: string;
    description: string | null;
    isActive: boolean;
    displayOrder: number;
    version: number;
    createdAt: string;
    updatedAt: string;
    createdBy: string | null;
    updatedBy: string | null;
    detail_url: string;
    delete_confirmation_url: string;
    delete_url: string;
}

export interface PaginatedData<T> {
    currentPage: number;
    data: T[];
    from: number | null;
    lastPage: number;
    perPage: number;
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
    eventCategoryName: string;
    slug: string;
    description: string;
    isActive: boolean;
    displayOrder: string;
    version?: number;
}
