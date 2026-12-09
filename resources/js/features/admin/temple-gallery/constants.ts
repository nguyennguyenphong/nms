import type {
    TempleGallerySortBy,
    TempleGallerySortDirection,
} from '@/features/admin/temple-gallery/types';

export const DEFAULT_SORT_BY: TempleGallerySortBy = 'updated_at';
export const DEFAULT_SORT_DIR: TempleGallerySortDirection = 'desc';
export const DEFAULT_PER_PAGE = 10;
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const SORT_ACCESSOR_TO_QUERY: Record<TempleGallerySortBy, TempleGallerySortBy> = {
    title: 'title',
    slug: 'slug',
    status: 'status',
    event_date: 'event_date',
    display_order: 'display_order',
    view_count: 'view_count',
    created_at: 'created_at',
    updated_at: 'updated_at',
};

export function isColumnAccessor(value: string): value is TempleGallerySortBy {
    return Object.prototype.hasOwnProperty.call(SORT_ACCESSOR_TO_QUERY, value);
}
