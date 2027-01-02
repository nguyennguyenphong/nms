export interface PaginatedResponse<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
}

export interface CursorPaginatedResponse<T> {
    data: T[];
    next_cursor: string | null;
    prev_cursor: string | null;
    per_page: number;
}

export interface StandardCrudUrls {
    index: string;
    create?: string | null;
    store?: string;
    show?: string | null;
    update?: string;
    deleteConfirmation?: string | null;
    delete?: string;
}
