import { z } from 'zod';

import {
    optionalEmailSchema,
    optionalSlugSchema,
    optionalTextSchema,
    optionalUrlSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeEventSchema = z
    .object({
        title: requiredTextSchema(255),
        slug: optionalSlugSchema,
        description: optionalTextSchema(5000),
        location: optionalTextSchema(500),
        contact_email: optionalEmailSchema,
        status: z.string().min(1, 'Vui lòng chọn trạng thái.'),
        meta_title: optionalTextSchema(255),
        meta_slug: optionalSlugSchema,
        meta_description: optionalTextSchema(500),
        canonical_url: optionalUrlSchema,
    })
    .passthrough();
