import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import type {
    BaseResourceRecord,
    ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

export interface SelectOption {
    value: string;
    label: string;
}

export interface CommentItem extends BaseResourceRecord {
    commentable_id: number | null;
    commentable_type: string | number | boolean | null;
    content: string | number | boolean | null;
    is_approved: boolean;
    is_pinned: boolean;
    is_spam: boolean;
    spam_reason: string | number | boolean | null;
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
    stats: {
        total: number;
        approved: number;
        spam: number;
    };
    urls: {
        index: string;
        create?: string | null;
    };
}

export interface CommentCreateProps {
    userOptions: SelectOption[];
    urls: {
        index: string;
        store: string;
    };
}

export interface CommentShowProps {
    item: CommentItem;
    userOptions: SelectOption[];
    urls: {
        index: string;
        update: string;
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
