import { z } from 'zod';

import {
    nonNegativeNumberSchema,
    optionalSlugSchema,
    optionalTextSchema,
    optionalUrlSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const templeMenuSchema = z
    .object({
        title: requiredTextSchema(255),
        title_vi: optionalTextSchema(255),
        title_en: optionalTextSchema(255),
        title_zh: optionalTextSchema(255),
        slug: optionalSlugSchema,
        link: optionalUrlSchema,
        icon: optionalTextSchema(100),
        guard_name: z.string().min(1, 'Vui lòng chọn phân vùng bảo vệ.'),
        visibility: z.string().min(1, 'Vui lòng chọn phạm vi hiển thị.'),
        type: z.string().min(1, 'Vui lòng chọn loại menu.'),
        target: z.string().min(1, 'Vui lòng chọn kiểu mở liên kết.'),
        display_order: nonNegativeNumberSchema,
        is_active: z.boolean(),
    })
    .passthrough();
