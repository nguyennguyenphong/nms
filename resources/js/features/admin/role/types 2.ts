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

export interface RoleItem {
    id: number;
    role_name: string;
    description: string | null;
    is_system: boolean;
    is_active: boolean;
    users_count: number;
    permissions_count: number;
    created_at: string | null;
    updated_at: string | null;
    created_by_name: string | null;
    updated_by_name: string | null;
    urls: {
        show: string;
        deleteConfirmation: string | null;
    };
}

export interface RoleFilters {
    search?: string | null;
    sortBy?: string;
    sortDir?: SortDirection;
    perPage?: number;
    page?: number;
}

export interface RoleIndexPageProps {
    roles: PaginatedData<RoleItem>;
    filters: RoleFilters;
    totalRoles: number;
    activeRoles: number;
    inactiveRoles: number;
    systemRoles: number;
    perPageOptions: number[];
    urls: {
        list: string;
        create: string;
    };
}

export interface RoleFormData {
    role_name: string;
    description: string;
    is_system: boolean;
    is_active: boolean;
}
