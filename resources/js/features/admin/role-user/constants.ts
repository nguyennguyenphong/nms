import type { SortDirection } from '@/features/admin/role-user/types';

export const DEFAULT_SORT_BY = 'updatedAt';
export const DEFAULT_SORT_DIR: SortDirection = 'desc';
export const PER_PAGE_OPTIONS = [10, 15, 25, 50] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<string, string> = {
    user_name: 'userName',
    role_name: 'roleName',
    assigned_at: 'assignedAt',
    revoked_at: 'revokedAt',
    is_active: 'isActive',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

export const QUERY_TO_COLUMN_ACCESSOR: Record<string, string> = {
    userName: 'user_name',
    roleName: 'role_name',
    assignedAt: 'assigned_at',
    revokedAt: 'revoked_at',
    isActive: 'is_active',
    createdAt: 'created_at',
    updatedAt: 'updated_at',
};
