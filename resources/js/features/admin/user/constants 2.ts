import type {
    UserSortBy,
    UserSortDirection,
} from '@/features/admin/user/types';

export const DEFAULT_PER_PAGE = 10;
export const DEFAULT_SORT_BY: UserSortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: UserSortDirection = 'desc';
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<string, UserSortBy> = {
    username: 'username',
    email: 'email',
    phone: 'phone',
    is_active: 'isActive',
    isActive: 'isActive',
    two_factor_enabled: 'twoFactorEnabled',
    twoFactorEnabled: 'twoFactorEnabled',
    last_login_at: 'lastLoginAt',
    lastLoginAt: 'lastLoginAt',
    locked_until: 'lockedUntil',
    lockedUntil: 'lockedUntil',
    created_at: 'createdAt',
    createdAt: 'createdAt',
    updated_at: 'updatedAt',
    updatedAt: 'updatedAt',
};

export const QUERY_TO_COLUMN_ACCESSOR: Record<UserSortBy, string> = {
    username: 'username',
    email: 'email',
    phone: 'phone',
    isActive: 'is_active',
    twoFactorEnabled: 'two_factor_enabled',
    lastLoginAt: 'last_login_at',
    lockedUntil: 'locked_until',
    createdAt: 'created_at',
    updatedAt: 'updated_at',
};
