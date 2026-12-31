import { z } from 'zod';

import {
    optionalSlugSchema,
    optionalTextSchema,
} from '@/shared/forms/commonSchemas';

export const donationFundSchema = z
    .object({
        fund_name: z
            .string()
            .trim()
            .min(5, 'Tên quỹ phải có ít nhất 5 ký tự.')
            .max(255, 'Tên quỹ không được vượt quá 255 ký tự.'),
        slug: optionalSlugSchema,
        description: optionalTextSchema(2000),
        goal_amount: z.union([
            z.literal(''),
            z.coerce.number().min(0, 'Mục tiêu quyên góp không được nhỏ hơn 0.'),
        ]),
        raised_amount: z.union([
            z.literal(''),
            z.coerce.number().min(0, 'Số tiền đã quyên góp không được nhỏ hơn 0.'),
        ]),
        start_date: z.string().nullable().optional(),
        end_date: z.string().nullable().optional(),
        display_order: z.union([
            z.literal(''),
            z.coerce
                .number()
                .int()
                .min(1, 'Thứ tự hiển thị tối thiểu là 1.')
                .max(9998, 'Thứ tự hiển thị tối đa là 9998.'),
        ]),
        is_active: z.boolean(),
    })
    .superRefine((data, ctx) => {
        if (data.start_date && data.end_date && data.end_date < data.start_date) {
            ctx.addIssue({
                code: z.ZodIssueCode.custom,
                path: ['end_date'],
                message: 'Ngày kết thúc không được nhỏ hơn ngày bắt đầu.',
            });
        }
    });
