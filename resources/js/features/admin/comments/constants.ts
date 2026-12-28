export const QUERY_TO_COLUMN_ACCESSOR: Record<string, string> = {
    content: 'content',
    commentableType: 'commentable_type',
    commentable_type: 'commentable_type',
    isApproved: 'is_approved',
    is_approved: 'is_approved',
    isPinned: 'is_pinned',
    is_pinned: 'is_pinned',
    isSpam: 'is_spam',
    is_spam: 'is_spam',
    likeCount: 'like_count',
    like_count: 'like_count',
    createdAt: 'created_at',
    created_at: 'created_at',
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
};

export const SORT_ACCESSOR_TO_QUERY: Record<string, string> = {
    content: 'content',
    commentable_type: 'commentableType',
    is_approved: 'isApproved',
    is_pinned: 'isPinned',
    is_spam: 'isSpam',
    like_count: 'likeCount',
    created_at: 'createdAt',
    updated_at: 'updatedAt',
};
