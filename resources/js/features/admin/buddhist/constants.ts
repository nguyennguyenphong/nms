import type {
    BuddhistSortBy,
    BuddhistSortDirection,
} from '@/features/admin/buddhist/types';

export const DEFAULT_PER_PAGE = 10;
export const DEFAULT_SORT_BY: BuddhistSortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: BuddhistSortDirection = 'desc';
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<string, string> = {
    full_name: 'fullName',
    fullName: 'fullName',
    dharma_name: 'dharmaName',
    dharmaName: 'dharmaName',
    date_of_birth: 'dateOfBirth',
    dateOfBirth: 'dateOfBirth',
    refuge_date: 'refugeDate',
    refugeDate: 'refugeDate',
    member_status: 'memberStatus',
    memberStatus: 'memberStatus',
    created_at: 'createdAt',
    createdAt: 'createdAt',
    updated_at: 'updatedAt',
    updatedAt: 'updatedAt',
};

export const QUERY_TO_COLUMN_ACCESSOR: Record<string, string> = {
    fullName: 'full_name',
    full_name: 'full_name',
    dharmaName: 'dharma_name',
    dharma_name: 'dharma_name',
    dateOfBirth: 'date_of_birth',
    date_of_birth: 'date_of_birth',
    refugeDate: 'refuge_date',
    refuge_date: 'refuge_date',
    memberStatus: 'member_status',
    member_status: 'member_status',
    createdAt: 'created_at',
    created_at: 'created_at',
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
};
