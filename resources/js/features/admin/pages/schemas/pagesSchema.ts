import { z } from 'zod';

import {
    optionalTextSchema,
    requiredTextSchema,
    slugSchema,
} from '@/shared/forms/commonSchemas';

export const pagesSchema = z.object({
    title: requiredTextSchema(255),
    slug: z
        .string()
        .trim()
        .min(1, 'Đường dẫn tĩnh không được để trống.')
        .pipe(slugSchema),
    version: optionalTextSchema(50),
    content: z.string().trim().min(1, 'Nội dung trang không được để trống.'),
    meta_title: optionalTextSchema(255),
    meta_description: optionalTextSchema(500),
    is_active: z.boolean(),
    is_system: z.boolean(),
});
