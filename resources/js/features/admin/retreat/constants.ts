import type {
    RetreatColumnAccessor,
    RetreatSortBy,
    RetreatSortDirection,
} from '@/features/admin/retreat/types';

export const DEFAULT_SORT_BY: RetreatSortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: RetreatSortDirection = 'desc';
export const DEFAULT_PER_PAGE = 10;
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<RetreatColumnAccessor, RetreatSortBy> = {
    retreat_name: 'retreatName',
    slug: 'slug',
    start_time: 'startTime',
    end_time: 'endTime',
    max_participants: 'maxParticipants',
    fee_amount: 'feeAmount',
    status: 'status',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

export const QUERY_TO_COLUMN_ACCESSOR: Record<string, RetreatColumnAccessor> = {
    retreatName: 'retreat_name',
    retreat_name: 'retreat_name',
    slug: 'slug',
    startTime: 'start_time',
    start_time: 'start_time',
    endTime: 'end_time',
    end_time: 'end_time',
    maxParticipants: 'max_participants',
    max_participants: 'max_participants',
    feeAmount: 'fee_amount',
    fee_amount: 'fee_amount',
    status: 'status',
    createdAt: 'created_at',
    created_at: 'created_at',
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
};

export function buildRetreatActionUrls(indexUrl: string, id: number): {
    detailUrl: string;
    deleteConfirmationUrl: string;
} {
    const base = indexUrl.replace(/\/+$/, '');

    return {
        detailUrl: `${base}/${id}`,
        deleteConfirmationUrl: `${base}/${id}/delete`,
    };
}
