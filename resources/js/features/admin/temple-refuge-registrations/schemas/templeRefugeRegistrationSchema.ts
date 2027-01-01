import { z } from 'zod';

import {
    optionalEmailSchema,
    optionalSlugSchema,
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeRefugeRegistrationSchema = z
    .object({
        slug: optionalSlugSchema,
        full_name: requiredTextSchema(255),
        gender: optionalTextSchema(50),
        phone: optionalTextSchema(50),
        email: optionalEmailSchema,
        address: optionalTextSchema(500),
        desired_dharma_name: optionalTextSchema(255),
        assigned_dharma_name: optionalTextSchema(255),
        refuge_master: optionalTextSchema(255),
        certificate_number: optionalTextSchema(100),
        status: z.string().min(1, 'Vui lòng chọn trạng thái.'),
        note: optionalTextSchema(5000),
    })
    .passthrough();
