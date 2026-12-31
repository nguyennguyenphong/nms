import { z } from 'zod';

import { optionalPhoneSchema } from '@/features/user/schemas/registrationSchemas';
import { optionalTextSchema } from '@/shared/forms/commonSchemas';

export const donationFormSchema = z
    .object({
        fund_id: z.string().trim().min(1, 'Vui lòng chọn quỹ công đức tiếp nhận.'),
        donor_name: z
            .string()
            .trim()
            .min(
                2,
                'Vui lòng nhập họ tên thí chủ (hoặc ghi "Phật tử ẩn danh").',
            )
            .max(255, 'Họ tên tối đa 255 ký tự.'),
        dharma_name: optionalTextSchema(255),
        phone: optionalPhoneSchema,
        payment_method: z
            .string()
            .trim()
            .min(1, 'Vui lòng chọn phương thức cúng dường.'),
        amount: z.union([z.number(), z.string()]),
        note: optionalTextSchema(1000),
    })
    .superRefine((data, ctx) => {
        if (data.payment_method === 'in_kind') {
            return;
        }
        const numericAmount =
            typeof data.amount === 'number'
                ? data.amount
                : Number(String(data.amount).replace(/,/g, '').trim());

        if (!Number.isFinite(numericAmount) || numericAmount < 10000) {
            ctx.addIssue({
                code: z.ZodIssueCode.custom,
                path: ['amount'],
                message: 'Số tiền phát tâm tối thiểu là 10.000 VNĐ.',
            });
            return;
        }

        if (numericAmount > 10_000_000_000) {
            ctx.addIssue({
                code: z.ZodIssueCode.custom,
                path: ['amount'],
                message: 'Số tiền vượt quá hạn mức giao dịch trực tuyến.',
            });
        }
    });

export type DonationFormValues = z.infer<typeof donationFormSchema>;
