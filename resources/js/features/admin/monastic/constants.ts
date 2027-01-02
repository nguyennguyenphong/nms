export const DEFAULT_SORT_BY = 'updatedAt';
export const DEFAULT_SORT_DIR = 'desc' as const;
export const DEFAULT_PER_PAGE = 10;

export const QUERY_TO_SORT_ACCESSOR: Record<string, string> = {
    dharmaName: 'dharma_name',
    dharma_name: 'dharma_name',
    fullName: 'full_name',
    full_name: 'full_name',
    gender: 'gender',
    rankTitle: 'rank_title',
    rank_title: 'rank_title',
    roleAtTemple: 'role_at_temple',
    role_at_temple: 'role_at_temple',
    displayOrder: 'display_order',
    display_order: 'display_order',
    isCurrent: 'is_current',
    is_current: 'is_current',
    isPublished: 'is_published',
    is_published: 'is_published',
    createdAt: 'created_at',
    created_at: 'created_at',
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
};

export const SORT_ACCESSOR_TO_QUERY: Record<string, string> = {
    dharma_name: 'dharmaName',
    dharmaName: 'dharmaName',
    full_name: 'fullName',
    fullName: 'fullName',
    gender: 'gender',
    rank_title: 'rankTitle',
    rankTitle: 'rankTitle',
    role_at_temple: 'roleAtTemple',
    roleAtTemple: 'roleAtTemple',
    display_order: 'displayOrder',
    displayOrder: 'displayOrder',
    is_current: 'isCurrent',
    isCurrent: 'isCurrent',
    is_published: 'isPublished',
    isPublished: 'isPublished',
    created_at: 'createdAt',
    createdAt: 'createdAt',
    updated_at: 'updatedAt',
    updatedAt: 'updatedAt',
};
