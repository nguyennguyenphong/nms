export const DEFAULT_PER_PAGE = 10;
export const DEFAULT_SORT_BY = 'updatedAt';
export const DEFAULT_SORT_DIR = 'desc' as const;
export const PER_PAGE_OPTIONS = [10, 25, 50, 100] as const;

export const QUERY_TO_COLUMN_ACCESSOR: Record<string, string> = {
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
    title: 'title',
    heroMode: 'hero_mode',
    hero_mode: 'hero_mode',
    displayOrder: 'display_order',
    display_order: 'display_order',
    is_active: 'is_active',
};

export const SORT_ACCESSOR_TO_QUERY: Record<string, string> = {
    updated_at: 'updatedAt',
    title: 'title',
    hero_mode: 'heroMode',
    display_order: 'displayOrder',
    is_active: 'isActive',
};
