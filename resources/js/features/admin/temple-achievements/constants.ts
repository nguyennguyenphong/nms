export const QUERY_TO_ACCESSOR: Record<string, string> = {
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
    createdAt: 'created_at',
    created_at: 'created_at',
    achievementName: 'achievement_name',
    achievement_name: 'achievement_name',
    slug: 'slug',
    displayOrder: 'display_order',
    display_order: 'display_order',
    isActive: 'is_active',
    is_active: 'is_active',
};

export const ACCESSOR_TO_QUERY: Record<string, string> = {
    updated_at: 'updatedAt',
    created_at: 'createdAt',
    achievement_name: 'achievementName',
    slug: 'slug',
    display_order: 'displayOrder',
    is_active: 'isActive',
};
