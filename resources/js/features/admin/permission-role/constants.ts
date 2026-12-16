import type { SortDirection } from '@/features/admin/permission-role/types';

export const DEFAULT_SORT_BY = 'updatedAt';
export const DEFAULT_SORT_DIR: SortDirection = 'desc';
export const PER_PAGE_OPTIONS = [10, 15, 25, 50] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<string, string> = {
    role_name: 'roleName',
    permission_name: 'permissionName',
    is_active: 'isActive',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

export const QUERY_TO_COLUMN_ACCESSOR: Record<string, string> = {
    roleName: 'role_name',
    permissionName: 'permission_name',
    isActive: 'is_active',
    createdAt: 'created_at',
    updatedAt: 'updated_at',
};
