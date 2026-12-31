import { z } from 'zod';

import {
    categoryTitleSchema,
    optionalSlugSchema,
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeGallerySchema = z
    .object({
        gallery_category_id: z
            .string()
            .min(1, 'Vui lòng chọn danh mục thư viện.'),
        title: categoryTitleSchema,
        slug: optionalSlugSchema,
        description: requiredTextSchema(2000),
        location: optionalTextSchema(255),
        photographer: optionalTextSchema(100),
        status: z.string().min(1, 'Vui lòng chọn trạng thái.'),
    })
    .passthrough();
