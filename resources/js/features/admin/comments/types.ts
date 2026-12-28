import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface CommentReplyItem {
    id: number;
    user_name?: string | null;
    content: string;
    is_approved: boolean;
    created_at?: string | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface CommentItem extends BaseResourceRecord {
    slug?: string | null;
    commentable_id: number | null;
    commentable_type: string | number | boolean | null;
    commentable_type_label?: string | null;
    parent_id?: string | null;
    parent_content?: string | null;
    parent_user_name?: string | null;
    replies?: CommentReplyItem[];
    content: string | number | boolean | null;
    is_approved: boolean;
    is_pinned: boolean;
    is_spam: boolean;
    spam_reason: string | number | boolean | null;
    like_count?: number | null;
    approved_at?: string | null;
    approved_by_name?: string | null;
    user_id: string | number | boolean | null;
    user_name: string | number | boolean | null;
    urls: {
        show: string;
        deleteConfirmation?: string | null;
    };
}

export interface CommentIndexProps {
    items: ResourcePaginatedData<CommentItem>;
    filters: BaseResourceFilters;
    stats?: {
        total: number;
        approved: number;
        pending: number;
        spam: number;
        deleted: number;
    };
    urls: {
        index: string;
        create?: string | null;
    };
}

export interface CommentCreateProps {
    userOptions: SelectOption[];
    targetTypeOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
    };
}

export interface CommentShowProps {
    item: CommentItem;
    userOptions: SelectOption[];
    targetTypeOptions: SelectOption[];
    urls: {
        index: string;
        update: string;
        reply: string;
        deleteConfirmation?: string | null;
    };
}

export interface CommentDeleteProps {
    item: CommentItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}
