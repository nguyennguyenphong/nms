import { z } from 'zod';

import {
    optionalSlugSchema,
    optionalTextSchema,
} from '@/shared/forms/commonSchemas';

export const dharmaVoiceSchema = z
    .object({
        category_id: z
            .string()
            .trim()
            .min(1, 'Vui lòng chọn danh mục pháp âm.'),
        has_account: z.boolean(),
        monastic_id: optionalTextSchema(50),
        monastic_name: optionalTextSchema(255),
        title: z
            .string()
            .trim()
            .min(5, 'Tiêu đề phải có ít nhất 5 ký tự.')
            .max(500, 'Tiêu đề không được vượt quá 500 ký tự.'),
        slug: optionalSlugSchema,
        description: optionalTextSchema(5000),
        content: optionalTextSchema(100000),
        type: z.string().trim().min(1, 'Vui lòng chọn định dạng pháp âm.'),
        media_url: optionalTextSchema(500),
        duration: z.union([
            z.literal(''),
            z.coerce.number().min(0, 'Thời lượng không được nhỏ hơn 0.'),
        ]),
        is_featured: z.boolean(),
        status: z.string().trim().min(1, 'Vui lòng chọn trạng thái.'),
    })
    .passthrough();
