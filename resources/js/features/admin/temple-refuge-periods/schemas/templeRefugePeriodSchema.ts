import { z } from 'zod';

import {
    optionalSlugSchema,
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeRefugePeriodSchema = z
    .object({
        title: requiredTextSchema(255),
        slug: optionalSlugSchema,
        ceremony_date: z.string().min(1, 'Vui lòng chọn ngày tổ chức lễ.'),
        refuge_master: optionalTextSchema(255),
        location: optionalTextSchema(255),
        description: optionalTextSchema(5000),
        is_open: z.boolean(),
        is_active: z.boolean(),
    })
    .passthrough();
