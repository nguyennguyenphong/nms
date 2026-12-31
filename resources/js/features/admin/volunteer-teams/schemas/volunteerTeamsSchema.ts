import { z } from 'zod';

import {
    optionalSlugSchema,
    optionalTextSchema,
} from '@/shared/forms/commonSchemas';

export const volunteerTeamFormSchema = z
    .object({
        team_name: z
            .string()
            .trim()
            .min(5, 'Tên ban/đội phải có ít nhất 5 ký tự.')
            .max(255, 'Tên ban/đội không được vượt quá 255 ký tự.'),
        slug: optionalSlugSchema,
        leader_id: z.string(),
        description: optionalTextSchema(2000),
        is_active: z.boolean(),
        is_registration_open: z.boolean(),
        registration_opens_at: z.string(),
        registration_closes_at: z.string(),
        max_members: z
            .union([z.string(), z.number()])
            .refine((val) => {
                if (val === '') {
                    return true;
                }
                const num = Number(val);
                return Number.isInteger(num) && num >= 1 && num <= 10000;
            }, 'Số lượng thành viên tối đa phải từ 1 đến 10.000.'),
    })
    .refine(
        (data) => {
            if (!data.registration_opens_at || !data.registration_closes_at) {
                return true;
            }
            return (
                new Date(data.registration_closes_at) >=
                new Date(data.registration_opens_at)
            );
        },
        {
            path: ['registration_closes_at'],
            message: 'Thời gian đóng đăng ký phải sau thời gian mở đăng ký.',
        },
    );
