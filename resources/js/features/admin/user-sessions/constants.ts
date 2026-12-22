export const USER_SESSION_QUERY_TO_ACCESSOR: Record<string, string> = {
    lastActivity: 'last_activity_at',
    lastActivityAt: 'last_activity_at',
    last_activity: 'last_activity_at',
    device: 'device',
    isSuspicious: 'is_suspicious',
    is_suspicious: 'is_suspicious',
    createdAt: 'created_at',
    created_at: 'created_at',
};

export const USER_SESSION_ACCESSOR_TO_QUERY: Record<string, string> = {
    last_activity_at: 'lastActivityAt',
    device: 'device',
    is_suspicious: 'isSuspicious',
    created_at: 'createdAt',
};
