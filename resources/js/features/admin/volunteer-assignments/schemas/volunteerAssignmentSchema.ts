import { z } from 'zod';

import {
    optionalSlugSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const volunteerAssignmentSchema = z
    .object({
        slug: optionalSlugSchema,
        team_id: z.string().min(1, 'Vui lòng chọn ban tình nguyện.'),
        buddhist_id: z.string().min(1, 'Vui lòng chọn tình nguyện viên.'),
        task_description: requiredTextSchema(2000),
        status: z.string().min(1, 'Vui lòng chọn trạng thái.'),
    })
    .passthrough();
