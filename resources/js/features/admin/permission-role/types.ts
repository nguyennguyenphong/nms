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

export interface PermissionRoleItem {
    id: number;
    role_id: number;
    permission_id: number;
    role_name: string | null;
    role_show_url: string | null;
    permission_name: string | null;
    permission_show_url: string | null;
    permission_resource: string | null;
    permission_action: string | null;
    is_active: boolean;
    is_protected_lockout?: boolean;
    created_at: string | null;
    updated_at: string | null;
    created_by_name: string | null;
    updated_by_name: string | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface PermissionRoleFilters {
    search?: string | null;
    sortBy?: string;
    sortDir?: SortDirection;
    perPage?: number;
    page?: number;
}

export interface PermissionRoleIndexPageProps {
    permissionRoles: PaginatedData<PermissionRoleItem>;
    filters: PermissionRoleFilters;
    totalAssignments: number;
    activeAssignments: number;
    inactiveAssignments: number;
    perPageOptions: number[];
    urls: {
        list: string;
        create: string;
    };
}

export interface PermissionRoleFormData {
    role_id: string;
    permission_id: string;
    is_active: boolean;
}
