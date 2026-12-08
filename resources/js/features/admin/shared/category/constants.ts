export const DEFAULT_SORT_BY = 'updatedAt' as const;
export const DEFAULT_SORT_DIR = 'desc' as const;
export const DEFAULT_PER_PAGE = 10;
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export type CategorySortDirection = 'asc' | 'desc';

export function buildCategoryActionUrls(indexUrl: string, id: number): {
    detailUrl: string;
    deleteConfirmationUrl: string;
} {
    const base = indexUrl.replace(/\/+$/, '');

    return {
        detailUrl: `${base}/${id}`,
        deleteConfirmationUrl: `${base}/${id}/delete`,
    };
}
