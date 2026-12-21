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

export interface SelectOption {
    value: string;
    label: string;
    disabled: boolean;
}

export interface RoleUserItem {
    id: number;
    user_id: number;
    role_id: number;
    user_name: string | null;
    user_email: string | null;
    user_show_url: string | null;
    role_name: string | null;
    role_show_url: string | null;
    is_active: boolean;
    is_protected_lockout?: boolean;
    assigned_at: string | null;
    assigned_by_name: string | null;
    revoked_at: string | null;
    revoked_by_name: string | null;
    created_at: string | null;
    updated_at: string | null;
    created_by_name: string | null;
    updated_by_name: string | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface RoleUserFilters {
    search?: string | null;
    sortBy?: string;
    sortDir?: SortDirection;
    perPage?: number;
    page?: number;
}

export interface RoleUserIndexPageProps {
    roleUsers: PaginatedData<RoleUserItem>;
    filters: RoleUserFilters;
    totalAssignments: number;
    activeAssignments: number;
    revokedAssignments: number;
    perPageOptions: number[];
    urls: {
        list: string;
        create: string;
    };
}

export interface RoleUserFormData {
    user_id: string;
    role_id: string;
    is_active: boolean;
}
