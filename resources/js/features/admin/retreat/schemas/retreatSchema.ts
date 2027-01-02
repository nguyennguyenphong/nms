import { z } from 'zod';

import {
    optionalSlugSchema,
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const retreatSchema = z
    .object({
        retreat_category_id: z
            .string()
            .min(1, 'Vui lòng chọn danh mục khóa tu.'),
        retreat_name: requiredTextSchema(255),
        slug: optionalSlugSchema,
        description: optionalTextSchema(5000),
        content: requiredTextSchema(200000),
        start_time: z.string().min(1, 'Vui lòng chọn thời gian bắt đầu.'),
        end_time: z.string().min(1, 'Vui lòng chọn thời gian kết thúc.'),
        status: z.string().min(1, 'Vui lòng chọn trạng thái.'),
    })
    .passthrough();
