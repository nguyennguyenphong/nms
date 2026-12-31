import { z } from 'zod';

import {
    ACCOUNT_AVATAR_MAX_SIZE_BYTES,
    ACCOUNT_PASSWORD_MAX_LENGTH,
    ACCOUNT_PASSWORD_MIN_LENGTH,
} from '@/features/admin/account/constants';
import {
    emailSchema,
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

const avatarValueSchema = z
    .custom<File | string | null>(
        (value) =>
            value === null ||
            value === undefined ||
            typeof value === 'string' ||
            (typeof File !== 'undefined' && value instanceof File),
    )
    .refine(
        (value) =>
            !(typeof File !== 'undefined' && value instanceof File) ||
            value.size <= ACCOUNT_AVATAR_MAX_SIZE_BYTES,
        'Ảnh đại diện không được vượt quá 2MB.',
    );

export const accountSettingsFormSchema = z.object({
    _method: z.literal('put'),
    username: requiredTextSchema(100),
    email: emailSchema,
    phone: optionalTextSchema(30),
    user_avatar: avatarValueSchema,
    remove_avatar: z.boolean(),
});

export const accountPasswordFormSchema = z
    .object({
        current_password: z
            .string()
            .min(1, 'Vui lòng nhập mật khẩu hiện tại.'),
        password: z
            .string()
            .min(
                ACCOUNT_PASSWORD_MIN_LENGTH,
                `Mật khẩu mới phải có ít nhất ${ACCOUNT_PASSWORD_MIN_LENGTH} ký tự.`,
            )
            .max(
                ACCOUNT_PASSWORD_MAX_LENGTH,
                `Mật khẩu mới tối đa ${ACCOUNT_PASSWORD_MAX_LENGTH} ký tự.`,
            ),
        password_confirmation: z
            .string()
            .min(1, 'Vui lòng xác nhận mật khẩu mới.'),
    })
    .refine((data) => data.password === data.password_confirmation, {
        path: ['password_confirmation'],
        message: 'Mật khẩu xác nhận không khớp.',
    });

export const accountTwoFactorFormSchema = z.object({
    two_factor_enabled: z.boolean(),
    current_password: z.string().min(1, 'Vui lòng nhập mật khẩu hiện tại.'),
});
