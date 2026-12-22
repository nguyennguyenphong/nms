export const ANNOUNCEMENT_QUERY_TO_ACCESSOR: Record<string, string> = {
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
    title: 'title',
    announcementType: 'announcement_type',
    audienceType: 'audience_type',
    priority: 'priority',
    status: 'status',
    isPinned: 'is_pinned',
};

export const ANNOUNCEMENT_ACCESSOR_TO_QUERY: Record<string, string> = {
    updated_at: 'updatedAt',
    title: 'title',
    announcement_type: 'announcementType',
    audience_type: 'audienceType',
    priority: 'priority',
    status: 'status',
    is_pinned: 'isPinned',
};

export const PRIORITY_COLORS: Record<string, string> = {
    low: 'gray',
    normal: 'blue',
    high: 'orange',
    urgent: 'red',
};
