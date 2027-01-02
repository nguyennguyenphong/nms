import { z } from 'zod';

import {
    optionalSlugSchema,
    optionalTextSchema,
    optionalUrlSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeWebAnnouncementSchema = z
    .object({
        title: requiredTextSchema(255),
        slug: optionalSlugSchema,
        summary: optionalTextSchema(1000),
        content: requiredTextSchema(50000),
        announcement_type: z.string().min(1, 'Vui lòng chọn loại thông báo.'),
        display_channel: z.string().min(1, 'Vui lòng chọn kênh hiển thị.'),
        audience_type: z.string().min(1, 'Vui lòng chọn đối tượng nhận.'),
        action_url: optionalUrlSchema,
        priority: z.string().min(1, 'Vui lòng chọn mức độ ưu tiên.'),
        status: z.string().min(1, 'Vui lòng chọn trạng thái.'),
    })
    .passthrough();
