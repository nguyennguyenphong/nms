import { z } from 'zod';

import {
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const roleFormSchema = z.object({
    role_name: requiredTextSchema(100),
    description: optionalTextSchema(1000),
    is_system: z.boolean(),
    is_active: z.boolean(),
});
