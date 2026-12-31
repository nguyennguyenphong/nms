import { z } from 'zod';

import {
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeRuleSchema = z
    .object({
        motto: requiredTextSchema(500),
        description: optionalTextSchema(10000),
        preamble: optionalTextSchema(20000),
        general_regulations: optionalTextSchema(50000),
        retreatant_rules: optionalTextSchema(50000),
        schedule_content: optionalTextSchema(50000),
        prohibited_items: optionalTextSchema(20000),
        note: optionalTextSchema(10000),
        is_active: z.boolean(),
    })
    .passthrough();
