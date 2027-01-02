import { z } from 'zod';

import {
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const monasticSchema = z
    .object({
        user_id: z
            .string()
            .trim()
            .min(1, 'Vui lòng chọn tài khoản người dùng.'),
        dharma_name: requiredTextSchema(100),
        full_name: optionalTextSchema(255),
        han_nom_name: optionalTextSchema(150),
        lineage_sect: optionalTextSchema(150),
        teacher_name: optionalTextSchema(255),
        gender: z.string().trim().min(1, 'Vui lòng chọn giới tính.'),
        role_at_temple: optionalTextSchema(150),
        rank_title: optionalTextSchema(150),
        education_level: optionalTextSchema(500),
        ordination_date: optionalTextSchema(50),
        precept_date: optionalTextSchema(50),
        display_order: z
            .union([z.number(), z.string()])
            .refine((val) => val !== '' && !Number.isNaN(Number(val)) && Number(val) >= 1, {
                message: 'Thứ tự hiển thị tối thiểu là 1.',
            }),
        is_current: z.boolean(),
        is_published: z.boolean(),
        is_deceased: z.boolean(),
        date_of_death: optionalTextSchema(50),
        biography: optionalTextSchema(100000),
    })
    .passthrough();
