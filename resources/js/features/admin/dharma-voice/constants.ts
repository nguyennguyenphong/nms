import type {
    DharmaVoiceColumnAccessor,
    DharmaVoiceSortBy,
    DharmaVoiceSortDirection,
} from '@/features/admin/dharma-voice/types';

export const DEFAULT_SORT_BY: DharmaVoiceSortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: DharmaVoiceSortDirection = 'desc';
export const DEFAULT_PER_PAGE = 10;
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<string, string> = {
    title: 'title',
    slug: 'slug',
    type: 'type',
    status: 'status',
    view_count: 'viewCount',
    viewCount: 'viewCount',
    is_featured: 'isFeatured',
    isFeatured: 'isFeatured',
    created_at: 'createdAt',
    createdAt: 'createdAt',
    updated_at: 'updatedAt',
    updatedAt: 'updatedAt',
};

export const QUERY_TO_SORT_ACCESSOR: Record<string, string> = {
    title: 'title',
    slug: 'slug',
    type: 'type',
    status: 'status',
    viewCount: 'view_count',
    view_count: 'view_count',
    isFeatured: 'is_featured',
    is_featured: 'is_featured',
    createdAt: 'created_at',
    created_at: 'created_at',
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
};

export function isColumnAccessor(
    value: string,
): value is DharmaVoiceColumnAccessor {
    return Object.hasOwn(SORT_ACCESSOR_TO_QUERY, value);
}

export function buildDharmaVoiceActionUrls(
    indexUrl: string,
    id: number,
): {
    detailUrl: string;
    deleteConfirmationUrl: string;
} {
    const base = indexUrl.replace(/\/+$/, '');

    return {
        detailUrl: `${base}/${id}`,
        deleteConfirmationUrl: `${base}/${id}/delete`,
    };
}
