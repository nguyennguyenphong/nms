import { z } from 'zod';

import {
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const permissionFormSchema = z.object({
    permission_name: requiredTextSchema(150),
    resource: z
        .string()
        .trim()
        .min(1, 'Vui lòng chọn tài nguyên.')
        .max(100, 'Tối đa 100 ký tự.'),
    action: z
        .string()
        .trim()
        .min(1, 'Vui lòng chọn hành động.')
        .max(100, 'Tối đa 100 ký tự.'),
    description: optionalTextSchema(1000),
    is_active: z.boolean(),
});
