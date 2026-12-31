import { z } from 'zod';

import {
    optionalEmailSchema,
    optionalTextSchema,
    optionalUrlSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const donationSchema = z
    .object({
        fund_id: z.string().trim().min(1, 'Vui lòng chọn quỹ công đức.'),
        buddhist_id: optionalTextSchema(50),
        donor_name: requiredTextSchema(255),
        donor_phone: optionalTextSchema(50),
        donor_email: optionalEmailSchema,
        is_anonymous: z.boolean(),
        amount: optionalTextSchema(50),
        currency: optionalTextSchema(10),
        payment_method: z
            .string()
            .trim()
            .min(1, 'Vui lòng chọn phương thức cúng dường.'),
        payment_reference: optionalTextSchema(255),
        dedication_note: optionalTextSchema(2000),
        related_event_id: optionalTextSchema(50),
        charity_activity_id: optionalTextSchema(50),
        status: z.string().trim().min(1, 'Vui lòng chọn trạng thái.'),
        receipt_issued: z.boolean(),
        receipt_url: optionalUrlSchema,
    })
    .passthrough()
    .superRefine((data, ctx) => {
        const isNonMonetary =
            data.payment_method === 'in_kind' ||
            data.payment_method === 'other';
        const rawAmount = (data.amount ?? '').trim();
        const numericAmount = rawAmount === '' ? NaN : Number(rawAmount);

        if (!isNonMonetary) {
            if (rawAmount === '' || Number.isNaN(numericAmount) || numericAmount < 1000) {
                ctx.addIssue({
                    code: z.ZodIssueCode.custom,
                    path: ['amount'],
                    message: 'Số tiền cúng dường phải từ 1.000 trở lên.',
                });
            }
        } else {
            if (rawAmount !== '' && (Number.isNaN(numericAmount) || numericAmount < 0)) {
                ctx.addIssue({
                    code: z.ZodIssueCode.custom,
                    path: ['amount'],
                    message: 'Giá trị ước tính không được nhỏ hơn 0.',
                });
            }
            if (
                (rawAmount === '' || numericAmount <= 0) &&
                (!data.payment_reference || data.payment_reference.trim() === '')
            ) {
                ctx.addIssue({
                    code: z.ZodIssueCode.custom,
                    path: ['payment_reference'],
                    message: 'Vui lòng nhập hiện vật hoặc mã tham chiếu.',
                });
            }
        }
    });
