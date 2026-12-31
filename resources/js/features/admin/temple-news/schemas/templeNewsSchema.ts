import { z } from 'zod';

import {
    optionalSlugSchema,
    optionalTextSchema,
    optionalUrlSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeNewsSchema = z
    .object({
        category_id: z.string().min(1, 'Vui lòng chọn danh mục tin tức.'),
        title: requiredTextSchema(255),
        slug: optionalSlugSchema,
        summary: optionalTextSchema(2000),
        content: requiredTextSchema(200000),
        video_url: optionalUrlSchema,
        status: z.string().min(1, 'Vui lòng chọn trạng thái.'),
        meta_title: optionalTextSchema(255),
        meta_slug: optionalSlugSchema,
        meta_description: optionalTextSchema(500),
        canonical_url: optionalUrlSchema,
    })
    .passthrough();
