import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface UserSessionItem extends BaseResourceRecord {
    id: string;
    user_id: number | null;
    username: string | null;
    email: string | null;
    ip_address: string | null;
    user_agent: string | null;
    device: string | null;
    is_suspicious: boolean;
    suspicious_reason: string | null;
    last_activity_at: string | null;
    expires_at: string | null;
    revoked_at: string | null;
    is_active: boolean;
    is_current?: boolean;
    created_at: string | null;
    urls: {
        show: string;
        revoke?: string | null;
        revokeAll?: string | null;
        delete?: string | null;
    };
}

export interface UserSessionIndexProps {
    items: ResourcePaginatedData<UserSessionItem>;
    filters: BaseResourceFilters & { status?: string | null };
    stats: {
        total: number;
        active: number;
        suspicious: number;
    };
    urls: {
        index: string;
    };
}

export interface UserSessionShowProps {
    item: UserSessionItem;
    urls: {
        index: string;
        revoke?: string | null;
        revokeAll?: string | null;
        delete?: string | null;
    };
}
