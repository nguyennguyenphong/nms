import { z } from 'zod';

import { requiredPhoneSchema } from '@/features/user/schemas/registrationSchemas';
import { optionalTextSchema } from '@/shared/forms/commonSchemas';

export const accountProfileSchema = z.object({
    full_name: z
        .string()
        .trim()
        .min(2, 'Họ và tên phải có ít nhất 2 ký tự.')
        .max(255, 'Họ và tên tối đa 255 ký tự.'),
    dharma_name: optionalTextSchema(255),
    gender: z.enum(['male', 'female'], {
        message: 'Vui lòng chọn giới tính hợp lệ.',
    }),
    phone: requiredPhoneSchema,
    occupation: optionalTextSchema(255),
    address: optionalTextSchema(500),
    volunteer_skills: z.array(z.string()),
});

export type AccountProfileFormValues = z.infer<typeof accountProfileSchema>;

export const accountChangePasswordSchema = z
    .object({
        current_password: z
            .string()
            .min(1, 'Vui lòng nhập mật khẩu hiện tại.')
            .max(100, 'Mật khẩu tối đa 100 ký tự.'),
        new_password: z
            .string()
            .min(8, 'Mật khẩu mới phải có ít nhất 8 ký tự.')
            .max(100, 'Mật khẩu mới tối đa 100 ký tự.'),
        new_password_confirmation: z
            .string()
            .min(1, 'Vui lòng xác nhận mật khẩu mới.'),
    })
    .refine(
        (data) => data.new_password === data.new_password_confirmation,
        {
            path: ['new_password_confirmation'],
            message: 'Mật khẩu xác nhận không khớp với mật khẩu mới.',
        },
    )
    .refine((data) => data.new_password !== data.current_password, {
        path: ['new_password'],
        message: 'Mật khẩu mới phải khác mật khẩu hiện tại.',
    });

export type AccountChangePasswordValues = z.infer<
    typeof accountChangePasswordSchema
>;
