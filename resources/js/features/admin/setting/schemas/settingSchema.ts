import { z } from 'zod';

import {
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

const settingOptionItemSchema = z.object({
    value: z.string(),
    label: z.string(),
});

export function createSettingFormSchema(hasExistingSecret = false) {
    return z
        .object({
            key_name: requiredTextSchema(100),
            group_name: requiredTextSchema(100),
            type: requiredTextSchema(50),
            options: z.array(settingOptionItemSchema),
            value: z.string(),
            description: optionalTextSchema(1000),
            is_encrypted: z.boolean(),
        })
        .superRefine((data, ctx) => {
            if (data.type === 'select') {
                const hasValidOption = data.options.some(
                    (opt) => opt.value.trim() !== '',
                );
                if (!hasValidOption) {
                    ctx.addIssue({
                        code: z.ZodIssueCode.custom,
                        path: ['options'],
                        message:
                            'Vui lòng cấu hình ít nhất một tùy chọn hợp lệ.',
                    });
                }
            }

            const isValueRequired =
                !(data.is_encrypted && hasExistingSecret) &&
                data.type !== 'boolean';

            if (isValueRequired && data.value.trim() === '') {
                ctx.addIssue({
                    code: z.ZodIssueCode.custom,
                    path: ['value'],
                    message: 'Trường này không được để trống.',
                });
                return;
            }

            if (
                data.type === 'json' &&
                !data.is_encrypted &&
                data.value.trim() !== ''
            ) {
                try {
                    JSON.parse(data.value);
                } catch {
                    ctx.addIssue({
                        code: z.ZodIssueCode.custom,
                        path: ['value'],
                        message: 'Giá trị phải là chuỗi JSON hợp lệ.',
                    });
                }
            }
        });
}

export const settingFormSchema = createSettingFormSchema(false);
