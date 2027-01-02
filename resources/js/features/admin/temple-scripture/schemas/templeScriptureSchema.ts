import { z } from 'zod';

import {
    optionalSlugSchema,
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeScriptureSchema = z
    .object({
        category_id: z.string().min(1, 'Vui lòng chọn danh mục kinh sách.'),
        title: requiredTextSchema(255),
        slug: optionalSlugSchema,
        author: optionalTextSchema(255),
        translator: optionalTextSchema(255),
        summary: requiredTextSchema(5000),
        is_featured: z.boolean(),
        is_public: z.boolean(),
        is_downloaded: z.boolean(),
    })
    .passthrough();
