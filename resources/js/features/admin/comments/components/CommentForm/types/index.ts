import type { CommentItem, SelectOption } from '@/features/admin/comments/types';

export interface CommentFormValues {
    commentable_type: string;
    commentable_id: number;
    user_id: string;
    content: string;
    is_approved: boolean;
    is_pinned: boolean;
    is_spam: boolean;
    spam_reason: string;
}

export interface CommentFormProps {
    item?: CommentItem;
    userOptions: SelectOption[];
    targetTypeOptions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
    method?: 'post' | 'put';
}
