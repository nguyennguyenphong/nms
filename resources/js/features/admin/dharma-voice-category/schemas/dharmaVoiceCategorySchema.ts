import { z } from 'zod';

import {
    categoryTitleSchema,
    optionalSlugSchema,
    optionalTextSchema,
} from '@/shared/forms/commonSchemas';

export const dharmaVoiceCategorySchema = z
    .object({
        dharma_category_name: categoryTitleSchema,
        slug: optionalSlugSchema,
        description: optionalTextSchema(2000),
        is_active: z.boolean(),
        display_order: z.union([
            z.literal(''),
            z.coerce
                .number()
                .int()
                .min(1, 'Thứ tự hiển thị tối thiểu là 1.')
                .max(9998, 'Thứ tự hiển thị tối đa là 9998.'),
        ]),
    })
    .passthrough();
