import { z } from 'zod';

import {
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const commentsSchema = z.object({
    commentable_type: requiredTextSchema(100),
    commentable_id: z.coerce
        .number()
        .int()
        .min(1, 'ID đối tượng không hợp lệ.'),
    user_id: optionalTextSchema(50),
    content: requiredTextSchema(5000),
    is_approved: z.boolean(),
    is_pinned: z.boolean(),
    is_spam: z.boolean(),
    spam_reason: optionalTextSchema(500),
});

export const commentReplySchema = z.object({
    reply_content: requiredTextSchema(5000),
});
