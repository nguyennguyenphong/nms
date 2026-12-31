import { z } from 'zod';

import {
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const buddhistSchema = z
    .object({
        user_id: z.string().trim().min(1, 'Vui lòng chọn tài khoản người dùng.'),
        dharma_name: optionalTextSchema(100),
        full_name: requiredTextSchema(255),
        date_of_birth: optionalTextSchema(50),
        gender: optionalTextSchema(50),
        address: optionalTextSchema(2000),
        city: optionalTextSchema(100),
        ward: optionalTextSchema(100),
        has_taken_refuge: z.boolean(),
        refuge_date: optionalTextSchema(50),
        refuge_master: optionalTextSchema(255),
        refuge_certificate_number: optionalTextSchema(50),
        occupation: optionalTextSchema(255),
        education_level: optionalTextSchema(100),
        volunteer_skills: z.array(z.string()),
        url_qualification: optionalTextSchema(255),
        member_status: z.boolean(),
    })
    .superRefine((data, ctx) => {
        if (data.has_taken_refuge) {
            if (!data.refuge_date || data.refuge_date.trim() === '') {
                ctx.addIssue({
                    code: z.ZodIssueCode.custom,
                    path: ['refuge_date'],
                    message: 'Vui lòng chọn ngày quy y.',
                });
            }
            if (!data.refuge_master || data.refuge_master.trim() === '') {
                ctx.addIssue({
                    code: z.ZodIssueCode.custom,
                    path: ['refuge_master'],
                    message: 'Vui lòng nhập bổn sư truyền giới.',
                });
            }
        }
    });
