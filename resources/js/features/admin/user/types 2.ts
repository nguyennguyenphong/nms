export interface UserItem {
    id: number;
    username: string;
    email: string;
    phone: string | null;
    is_active: boolean;
    user_avatar: string | null;
    last_login_at: string | null;
    last_login_ip: string | null;
    login_attempts: number;
    locked_until: string | null;
    email_verified_at: string | null;
    phone_verified_at: string | null;
    two_factor_enabled: boolean;
    image_qr: string | null;
    deleted_at: string | null;
    created_at: string | null;
    updated_at: string | null;
    created_by: number | null;
    updated_by: number | null;
    created_name: string | null;
    updated_name: string | null;
    roles: string[];
    detail_url: string;
    delete_confirmation_url: string;
    delete_url: string;
    lock_url: string;
}

export type UserSortBy =
    | 'username'
    | 'email'
    | 'phone'
    | 'isActive'
    | 'twoFactorEnabled'
    | 'lastLoginAt'
    | 'lockedUntil'
    | 'createdAt'
    | 'updatedAt';

export type UserSortDirection = 'asc' | 'desc';

export interface UserFilters {
    search?: string | null;
    sortBy?: UserSortBy;
    sortDir?: UserSortDirection;
    perPage?: number;
    page?: number;
}

export interface UserUrls {
    index: string;
    create?: string;
    store?: string;
    update?: string;
    lock?: string;
    resetPassword?: string;
    deleteConfirmation?: string;
    delete?: string;
}

export interface PaginatedData<T> {
    data: T[];
    current_page: number;
    per_page: number;
    total: number;
    last_page: number;
}

export interface UserIndexPageProps {
    users: PaginatedData<UserItem>;
    totalUsers: number;
    totalActive: number;
    totalInactive: number;
    totalLocked: number;
    totalDeleted: number;
    filters: UserFilters;
    urls: UserUrls;
}
