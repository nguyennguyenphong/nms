import { z } from 'zod';

import {
    categoryTitleSchema,
    optionalSlugSchema,
    optionalTextSchema,
} from '@/shared/forms/commonSchemas';

export const retreatCategorySchema = z
    .object({
        retreat_category_name: categoryTitleSchema,
        slug: optionalSlugSchema,
        description: optionalTextSchema(2000),
        is_active: z.boolean(),
    })
    .passthrough();
