import { z } from 'zod';

import {
    optionalSlugSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeTagSchema = z
    .object({
        name: requiredTextSchema(255),
        slug: optionalSlugSchema,
    })
    .passthrough();
