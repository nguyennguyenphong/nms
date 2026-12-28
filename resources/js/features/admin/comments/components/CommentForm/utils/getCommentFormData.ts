import type { CommentFormValues } from '@/features/admin/comments/components/CommentForm/types';
import type { CommentItem } from '@/features/admin/comments/types';

export function getCommentFormData(item?: CommentItem): CommentFormValues {
    return {
        commentable_type:
            item?.commentable_type != null
                ? String(item.commentable_type)
                : 'temple_news',
        commentable_id: item?.commentable_id ?? 1,
        user_id: item?.user_id != null ? String(item.user_id) : '',
        content: item?.content != null ? String(item.content) : '',
        is_approved: item ? Boolean(item.is_approved) : false,
        is_pinned: item ? Boolean(item.is_pinned) : false,
        is_spam: item ? Boolean(item.is_spam) : false,
        spam_reason: item?.spam_reason != null ? String(item.spam_reason) : '',
    };
}
