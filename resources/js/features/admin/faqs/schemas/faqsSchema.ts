import { z } from 'zod';

import {
    emailSchema,
    optionalSlugSchema,
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const faqsSchema = z
    .object({
        question: requiredTextSchema(500),
        slug: optionalSlugSchema,
        category: z.string().trim().min(1, 'Vui lòng chọn danh mục.'),
        answer: optionalTextSchema(20000),
        asker_name: requiredTextSchema(255),
        asker_email: emailSchema,
        is_featured: z.boolean(),
        show_on_website: z.boolean(),
        send_email_on_answer: z.boolean(),
        display_order: z.coerce
            .number()
            .int()
            .min(0, 'Thứ tự hiển thị không được nhỏ hơn 0.')
            .max(9999, 'Thứ tự hiển thị tối đa là 9999.'),
        is_active: z.boolean(),
    })
    .superRefine((data, ctx) => {
        if (
            data.show_on_website &&
            (!data.answer || data.answer.trim() === '')
        ) {
            ctx.addIssue({
                code: z.ZodIssueCode.custom,
                path: ['answer'],
                message: 'Vui lòng nhập câu trả lời khi hiển thị trên website.',
            });
        }
    });
