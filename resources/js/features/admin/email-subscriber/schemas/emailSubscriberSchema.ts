import { z } from 'zod';

import {
    emailSchema,
    optionalTextSchema,
} from '@/shared/forms/commonSchemas';

export const emailSubscriberSchema = z.object({
    email: emailSchema,
    name: optionalTextSchema(255),
    phone: optionalTextSchema(20),
    buddhist_id: optionalTextSchema(50),
    user_id: optionalTextSchema(50),
    subscription_type: z
        .array(z.string())
        .min(1, 'Vui lòng chọn ít nhất một loại đăng ký.'),
    frequency: z.string().trim().min(1, 'Vui lòng chọn tần suất nhận tin.'),
    status: z.string().trim().min(1, 'Vui lòng chọn trạng thái.'),
});
