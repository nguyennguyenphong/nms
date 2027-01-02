import { z } from 'zod';

import { emailSchema } from '@/shared/forms/commonSchemas';

export const loginFormSchema = z.object({
    email: emailSchema,
    password: z.string().min(1, 'Vui lòng nhập mật khẩu.'),
    remember: z.boolean(),
    redirect: z.string(),
    cf_turnstile_response: z.string(),
});

export const forgotPasswordFormSchema = z.object({
    email: emailSchema,
    cf_turnstile_response: z.string(),
});

export const confirmPasswordFormSchema = z
    .object({
        password: z
            .string()
            .min(8, 'Mật khẩu phải có ít nhất 8 ký tự.'),
        password_confirmation: z
            .string()
            .min(8, 'Vui lòng xác nhận mật khẩu.'),
    })
    .refine((data) => data.password === data.password_confirmation, {
        path: ['password_confirmation'],
        message: 'Mật khẩu xác nhận không khớp.',
    });

export const otpFormSchema = z.object({
    otp: z
        .string()
        .regex(/^\d{6}$/, 'Mã xác thực OTP phải gồm 6 chữ số.'),
});
