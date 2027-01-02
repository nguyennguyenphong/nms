import { z } from 'zod';

import { USER_PASSWORD_PATTERN } from '@/features/admin/user/utils/passwordGenerator';
import {
    emailSchema,
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

const MAX_AVATAR_BYTES = 2 * 1024 * 1024;

const fileOrStringSchema = z.custom<File | string | null>(
    (value) =>
        value === null ||
        value === undefined ||
        typeof value === 'string' ||
        (typeof File !== 'undefined' && value instanceof File),
);

const avatarValueSchema = fileOrStringSchema.refine(
    (value) =>
        !(typeof File !== 'undefined' && value instanceof File) ||
        value.size <= MAX_AVATAR_BYTES,
    'Ảnh đại diện không được vượt quá 2MB.',
);

export function createUserFormSchema(isUpdate = false) {
    return z
        .object({
            username: requiredTextSchema(100),
            email: emailSchema,
            phone: optionalTextSchema(30),
            password: z.string(),
            is_active: z.boolean(),
            two_factor_enabled: z.boolean(),
            locked_until: z.string(),
            user_avatar: avatarValueSchema,
            remove_user_avatar: z.boolean(),
            image_qr: fileOrStringSchema,
            remove_image_qr: z.boolean(),
        })
        .superRefine((data, ctx) => {
            if (!isUpdate) {
                if (!data.password || data.password.length === 0) {
                    ctx.addIssue({
                        code: z.ZodIssueCode.custom,
                        path: ['password'],
                        message: 'Vui lòng nhập mật khẩu.',
                    });
                } else if (!USER_PASSWORD_PATTERN.test(data.password)) {
                    ctx.addIssue({
                        code: z.ZodIssueCode.custom,
                        path: ['password'],
                        message:
                            'Mật khẩu phải từ 8–20 ký tự, bao gồm chữ cái và chữ số.',
                    });
                }
            }
        });
}

export const userFormSchema = createUserFormSchema(false);
