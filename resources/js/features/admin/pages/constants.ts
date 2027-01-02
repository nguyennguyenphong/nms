import type { SortDirection } from '@/features/admin/pages/types';

export const DEFAULT_SORT_BY = 'updatedAt';
export const DEFAULT_SORT_DIR: SortDirection = 'desc';
export const DEFAULT_PER_PAGE = 10;
export const PER_PAGE_OPTIONS = [10, 25, 50, 100];

export const QUERY_TO_COLUMN_ACCESSOR: Record<string, string> = {
    title: 'title',
    slug: 'slug',
    version: 'version',
    isActive: 'is_active',
    is_active: 'is_active',
    isSystem: 'is_system',
    is_system: 'is_system',
    createdAt: 'created_at',
    created_at: 'created_at',
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
};

export const SORT_ACCESSOR_TO_QUERY: Record<string, string> = {
    title: 'title',
    slug: 'slug',
    version: 'version',
    is_active: 'isActive',
    isActive: 'isActive',
    is_system: 'isSystem',
    isSystem: 'isSystem',
    created_at: 'createdAt',
    createdAt: 'createdAt',
    updated_at: 'updatedAt',
    updatedAt: 'updatedAt',
};
