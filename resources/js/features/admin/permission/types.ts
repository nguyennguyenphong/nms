export type SortDirection = 'asc' | 'desc';

export interface SelectOption {
    value: string;
    label: string;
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

export interface PermissionRoleSummary {
    id: number;
    role_name: string;
    show_url: string;
}

export interface PermissionItem {
    id: number;
    permission_name: string;
    resource: string;
    action: string;
    description: string | null;
    is_active: boolean;
    is_core_protected?: boolean;
    roles: PermissionRoleSummary[];
    created_at: string | null;
    updated_at: string | null;
    created_by_name: string | null;
    updated_by_name: string | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface PermissionFilters {
    search?: string | null;
    sortBy?: string;
    sortDir?: SortDirection;
    perPage?: number;
    page?: number;
}

export interface PermissionIndexPageProps {
    permissions: PaginatedData<PermissionItem>;
    filters: PermissionFilters;
    totalPermissions: number;
    activePermissions: number;
    inactivePermissions: number;
    perPageOptions: number[];
    urls: {
        list: string;
        create: string;
    };
}

export interface PermissionFormData {
    permission_name: string;
    resource: string;
    action: string;
    description: string;
    is_active: boolean;
}
