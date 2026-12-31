import { z } from 'zod';

import {
    optionalSlugSchema,
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeNotificationCampaignSchema = z
    .object({
        notification_category_id: z
            .string()
            .min(1, 'Vui lòng chọn danh mục thông báo.'),
        template_id: z.string().min(1, 'Vui lòng chọn mẫu thông báo.'),
        title: requiredTextSchema(255),
        slug: optionalSlugSchema,
        description: optionalTextSchema(5000),
        channel: z.string().min(1, 'Vui lòng chọn kênh gửi.'),
        target_type: z.string().min(1, 'Vui lòng chọn nhóm đối tượng.'),
        schedule_type: z.string().min(1, 'Vui lòng chọn hình thức lập lịch.'),
        status: z.string().min(1, 'Vui lòng chọn trạng thái.'),
    })
    .passthrough();
