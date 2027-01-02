import { z } from 'zod';

import {
    nonNegativeNumberSchema,
    optionalSlugSchema,
    optionalTextSchema,
    optionalUrlSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeHeroSchema = z
    .object({
        title: requiredTextSchema(255),
        slug: optionalSlugSchema,
        hero_mode: z.string().min(1, 'Vui lòng chọn chế độ hiển thị.'),
        description: optionalTextSchema(5000),
        cta_text: optionalTextSchema(255),
        cta_link: optionalUrlSchema,
        display_order: nonNegativeNumberSchema,
        is_active: z.boolean(),
    })
    .passthrough();
