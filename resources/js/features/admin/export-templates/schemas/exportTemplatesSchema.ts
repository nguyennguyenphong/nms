import { z } from 'zod';

import {
    optionalSlugSchema,
    optionalTextSchema,
    requiredTextSchema,
} from '@/shared/forms/commonSchemas';

export const exportTemplateFormSchema = z.object({
    model_id: z.string(),
    model_type: requiredTextSchema(255),
    name: requiredTextSchema(255),
    slug: optionalSlugSchema,
    type: requiredTextSchema(50),
    description: optionalTextSchema(1000),
    html_content: z
        .string()
        .trim()
        .min(1, 'Nội dung HTML không được để trống.'),
    css_content: z.string(),
    variables: z.string().refine((val) => {
        if (val.trim() === '') {
            return true;
        }
        try {
            const parsed: unknown = JSON.parse(val);
            return (
                Array.isArray(parsed) ||
                (typeof parsed === 'object' && parsed !== null)
            );
        } catch {
            return false;
        }
    }, 'Biến mẫu phải là chuỗi JSON hợp lệ.'),
    orientation: requiredTextSchema(50),
    paper_size: requiredTextSchema(50),
    is_active: z.boolean(),
});
