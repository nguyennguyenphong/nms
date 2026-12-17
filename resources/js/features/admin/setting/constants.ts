import type { SortDirection } from '@/features/admin/setting/types';

export const DEFAULT_SORT_BY = 'updatedAt';
export const DEFAULT_SORT_DIR: SortDirection = 'desc';
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<string, string> = {
    key_name: 'keyName',
    group_name: 'groupName',
    type: 'type',
    is_encrypted: 'isEncrypted',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

export const QUERY_TO_COLUMN_ACCESSOR: Record<string, string> = {
    keyName: 'key_name',
    groupName: 'group_name',
    type: 'type',
    isEncrypted: 'is_encrypted',
    createdAt: 'created_at',
    updatedAt: 'updated_at',
};
