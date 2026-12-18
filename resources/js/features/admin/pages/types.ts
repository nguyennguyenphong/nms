export type SortDirection = 'asc' | 'desc';

export interface PaginatedData<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
}

export interface PageItem {
    id: number;
    title: string;
    slug: string;
    version: string | null;
    content: string;
    meta_title: string | null;
    meta_description: string | null;
    is_active: boolean;
    is_system: boolean;
    created_at: string | null;
    updated_at: string | null;
    created_by_name: string | null;
    updated_by_name: string | null;
    urls: {
        show: string;
        deleteConfirmation: string | null;
    };
}

export interface PageFilters {
    search?: string | null;
    status?: string | null;
    systemType?: string | null;
    sortBy?: string;
    sortDir?: SortDirection;
    perPage?: number;
    page?: number;
}

export interface PageIndexPageProps {
    pages: PaginatedData<PageItem>;
    filters: PageFilters;
    totalPages: number;
    activePages: number;
    systemPages: number;
    customPages: number;
    perPageOptions: number[];
    urls: {
        index: string;
        create: string;
    };
}
