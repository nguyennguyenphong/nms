import { z } from 'zod';

import {
    nonNegativeNumberSchema,
    optionalSlugSchema,
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeAchievementSchema = z
    .object({
        achievement_name: requiredTextSchema(255),
        slug: optionalSlugSchema,
        achievement_icon: optionalTextSchema(100),
        achievement_icon_color: optionalTextSchema(50),
        display_order: nonNegativeNumberSchema,
        is_active: z.boolean(),
    })
    .passthrough();
