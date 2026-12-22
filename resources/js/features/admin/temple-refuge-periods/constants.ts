export const REFUGE_PERIOD_QUERY_TO_ACCESSOR: Record<string, string> = {
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
    createdAt: 'created_at',
    created_at: 'created_at',
    title: 'title',
    slug: 'slug',
    ceremonyDate: 'ceremony_date',
    ceremony_date: 'ceremony_date',
    isOpen: 'is_open',
    is_open: 'is_open',
    isActive: 'is_active',
    is_active: 'is_active',
};

export const REFUGE_PERIOD_ACCESSOR_TO_QUERY: Record<string, string> = {
    updated_at: 'updatedAt',
    created_at: 'createdAt',
    title: 'title',
    slug: 'slug',
    ceremony_date: 'ceremonyDate',
    is_open: 'isOpen',
    is_active: 'isActive',
};
