import { z } from 'zod';

export const requiredTextSchema = (max = 255) =>
    z
        .string()
        .trim()
        .min(1, 'Trường này không được để trống.')
        .max(max, `Tối đa ${max} ký tự.`);

export const categoryTitleSchema = z
    .string()
    .trim()
    .min(5, 'Tiêu đề phải có ít nhất 5 ký tự.')
    .max(255, 'Tiêu đề không được vượt quá 255 ký tự.');

export const optionalTextSchema = (max = 5000) =>
    z.string().max(max, `Tối đa ${max} ký tự.`).optional().or(z.literal(''));

export const slugSchema = z
    .string()
    .trim()
    .max(255, 'Đường dẫn tĩnh không được vượt quá 255 ký tự.')
    .refine(
        (val) => val === '' || /^[a-z0-9]+(?:-[a-z0-9]+)*$/i.test(val),
        'Đường dẫn tĩnh chỉ gồm chữ cái không dấu, chữ số và dấu gạch ngang.',
    );

export const optionalSlugSchema = slugSchema.optional().or(z.literal(''));

export const emailSchema = z
    .string()
    .trim()
    .min(1, 'Vui lòng nhập địa chỉ email.')
    .email('Địa chỉ email không hợp lệ.')
    .max(255, 'Email tối đa 255 ký tự.');

export const optionalEmailSchema = z
    .string()
    .trim()
    .max(255, 'Email tối đa 255 ký tự.')
    .refine(
        (val) => val === '' || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val),
        'Địa chỉ email không hợp lệ.',
    )
    .optional()
    .or(z.literal(''));

export const optionalUrlSchema = z
    .string()
    .trim()
    .max(2048, 'URL quá dài.')
    .refine((val) => {
        if (val === '' || val.startsWith('/')) {
            return !val.startsWith('//');
        }
        try {
            const parsed = new URL(val);
            return parsed.protocol === 'http:' || parsed.protocol === 'https:';
        } catch {
            return false;
        }
    }, 'Đường dẫn URL không hợp lệ (chỉ chấp nhận http://, https:// hoặc /...).')
    .optional()
    .or(z.literal(''));

export const nonNegativeNumberSchema = z.coerce
    .number()
    .min(0, 'Giá trị không được nhỏ hơn 0.');

export const seoFieldsSchema = z.object({
    meta_title: optionalTextSchema(255),
    meta_slug: optionalSlugSchema,
    meta_description: optionalTextSchema(500),
    meta_keywords: optionalTextSchema(500),
    canonical_url: optionalUrlSchema,
});

export const baseCategoryFormSchema = z
    .object({
        title: categoryTitleSchema,
        slug: optionalSlugSchema,
        description: optionalTextSchema(5000),
        status: z.string().min(1, 'Vui lòng chọn trạng thái.'),
    })
    .passthrough();
