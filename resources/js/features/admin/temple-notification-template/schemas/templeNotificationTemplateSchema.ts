import { z } from 'zod';

import {
    optionalSlugSchema,
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeNotificationTemplateSchema = z
    .object({
        name: requiredTextSchema(255),
        slug: optionalSlugSchema,
        description: optionalTextSchema(5000),
        channel: z.string().min(1, 'Vui lòng chọn kênh thông báo.'),
        subject: optionalTextSchema(255),
        is_active: z.boolean(),
    })
    .passthrough();
