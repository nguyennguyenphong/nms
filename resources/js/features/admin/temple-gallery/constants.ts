import type {
    TempleGalleryColumnAccessor,
    TempleGallerySortBy,
    TempleGallerySortDirection,
} from '@/features/admin/temple-gallery/types';

export const DEFAULT_SORT_BY: TempleGallerySortBy = 'updatedAt';
export const DEFAULT_SORT_DIR: TempleGallerySortDirection = 'desc';
export const DEFAULT_PER_PAGE = 10;
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<
    TempleGalleryColumnAccessor,
    TempleGallerySortBy
> = {
    title: 'title',
    slug: 'slug',
    status: 'status',
    event_date: 'eventDate',
    display_order: 'displayOrder',
    view_count: 'viewCount',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};

export const QUERY_TO_SORT_ACCESSOR: Record<string, TempleGalleryColumnAccessor> = {
    title: 'title',
    slug: 'slug',
    status: 'status',
    eventDate: 'event_date',
    event_date: 'event_date',
    displayOrder: 'display_order',
    display_order: 'display_order',
    viewCount: 'view_count',
    view_count: 'view_count',
    createdAt: 'created_at',
    created_at: 'created_at',
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
};

export function isColumnAccessor(value: string): value is TempleGalleryColumnAccessor {
    return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
}
