import { z } from 'zod';

import { emailSchema, optionalTextSchema } from '@/shared/forms/commonSchemas';

const EMAIL_OR_PHONE_REGEX =
    /^(?:[^\s@]+@[^\s@]+\.[^\s@]+|(?:0|\+84)[0-9\s.-]{8,13})$/;

export const loginSchema = z.object({
    email: z
        .string()
        .trim()
        .min(1, 'Vui lòng nhập email hoặc số điện thoại.')
        .max(255, 'Tối đa 255 ký tự.')
        .refine(
            (val) => EMAIL_OR_PHONE_REGEX.test(val),
            'Vui lòng nhập địa chỉ email hoặc số điện thoại hợp lệ.',
        ),
    password: z
        .string()
        .min(8, 'Mật khẩu phải có ít nhất 8 ký tự.')
        .max(100, 'Mật khẩu không được vượt quá 100 ký tự.'),
    remember: z.boolean(),
});

export type LoginFormValues = z.infer<typeof loginSchema>;

export const registerSchema = z.object({
    full_name: z
        .string()
        .trim()
        .min(2, 'Họ và tên phải có ít nhất 2 ký tự.')
        .max(255, 'Họ và tên tối đa 255 ký tự.'),
    dharma_name: optionalTextSchema(255),
    email: emailSchema,
    password: z
        .string()
        .min(8, 'Mật khẩu phải có ít nhất 8 ký tự.')
        .max(100, 'Mật khẩu không được vượt quá 100 ký tự.'),
});

export type RegisterFormValues = z.infer<typeof registerSchema>;

export const forgotPasswordSchema = z.object({
    email: emailSchema,
});

export type ForgotPasswordFormValues = z.infer<typeof forgotPasswordSchema>;

export const verifyOtpSchema = z.object({
    otp: z
        .string()
        .trim()
        .min(1, 'Vui lòng nhập mã xác thực OTP.')
        .regex(/^\d{6}$/, 'Mã xác thực OTP phải gồm đúng 6 chữ số.'),
});

export type VerifyOtpFormValues = z.infer<typeof verifyOtpSchema>;

export const resetPasswordSchema = z
    .object({
        password: z
            .string()
            .min(8, 'Mật khẩu mới phải có ít nhất 8 ký tự.')
            .max(100, 'Mật khẩu mới không được vượt quá 100 ký tự.'),
        password_confirmation: z
            .string()
            .min(1, 'Vui lòng xác nhận mật khẩu mới.'),
    })
    .refine((data) => data.password === data.password_confirmation, {
        path: ['password_confirmation'],
        message: 'Mật khẩu xác nhận chưa khớp.',
    });

export type ResetPasswordFormValues = z.infer<typeof resetPasswordSchema>;
