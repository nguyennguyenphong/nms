import { z } from 'zod';

import {
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeAbbotSchema = z
    .object({
        dharma_name: requiredTextSchema(255),
        full_name: optionalTextSchema(255),
        han_nom_name: optionalTextSchema(255),
        tenure: optionalTextSchema(255),
        home_town: optionalTextSchema(255),
        education: optionalTextSchema(1000),
        lineage_sect: optionalTextSchema(255),
        teacher_name: optionalTextSchema(255),
        achievements: optionalTextSchema(10000),
        note: optionalTextSchema(5000),
        is_current: z.boolean(),
        is_published: z.boolean(),
        status: z.boolean(),
    })
    .passthrough();
