import { z } from 'zod';

import {
    optionalSlugSchema,
    optionalTextSchema,
    optionalUrlSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const charityActivitySchema = z
    .object({
        fund_id: optionalTextSchema(50),
        type: z.string().trim().min(1, 'Vui lòng chọn loại hoạt động.'),
        title: requiredTextSchema(255),
        slug: optionalSlugSchema,
        description: optionalTextSchema(2000),
        content: z.string().trim().min(1, 'Nội dung không được để trống.'),
        address: optionalTextSchema(255),
        start_date: optionalTextSchema(50),
        end_date: optionalTextSchema(50),
        target_amount: z.union([
            z.literal(''),
            z.coerce.number().min(0, 'Giá trị không được nhỏ hơn 0.'),
        ]),
        status: z.string().trim().min(1, 'Vui lòng chọn trạng thái.'),
        tags: z.array(z.string()).min(1, 'Vui lòng nhập ít nhất một thẻ.'),
        meta_title: optionalTextSchema(255),
        meta_slug: optionalSlugSchema,
        meta_description: optionalTextSchema(500),
        meta_keywords: z.array(z.string()),
        canonical_url: optionalUrlSchema,
    })
    .passthrough()
    .superRefine((data, ctx) => {
        if (data.start_date && data.end_date && data.end_date < data.start_date) {
            ctx.addIssue({
                code: z.ZodIssueCode.custom,
                path: ['end_date'],
                message: 'Ngày kết thúc không được nhỏ hơn ngày bắt đầu.',
            });
        }
    });
