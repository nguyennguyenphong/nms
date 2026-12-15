import type {
    TempleAbbotSortBy,
    TempleAbbotSortDirection,
} from '@/features/admin/temple-abbot/types';

export const DEFAULT_PER_PAGE = 10;
export const DEFAULT_SORT_BY: TempleAbbotSortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: TempleAbbotSortDirection = 'desc';
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<string, TempleAbbotSortBy> = {
    dharma_name: 'dharmaName',
    dharmaName: 'dharmaName',
    full_name: 'fullName',
    fullName: 'fullName',
    date_of_birth: 'dateOfBirth',
    dateOfBirth: 'dateOfBirth',
    tenure: 'tenure',
    tenure_start_year: 'tenureStartYear',
    tenureStartYear: 'tenureStartYear',
    is_current: 'isCurrent',
    isCurrent: 'isCurrent',
    is_published: 'isPublished',
    isPublished: 'isPublished',
    display_order: 'displayOrder',
    displayOrder: 'displayOrder',
    created_at: 'createdAt',
    createdAt: 'createdAt',
    updated_at: 'updatedAt',
    updatedAt: 'updatedAt',
};

export const QUERY_TO_COLUMN_ACCESSOR: Record<TempleAbbotSortBy, string> = {
    dharmaName: 'dharma_name',
    fullName: 'full_name',
    dateOfBirth: 'date_of_birth',
    tenure: 'tenure',
    tenureStartYear: 'tenure_start_year',
    isCurrent: 'is_current',
    isPublished: 'is_published',
    displayOrder: 'display_order',
    createdAt: 'created_at',
    updatedAt: 'updated_at',
};
