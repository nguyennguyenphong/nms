import { z } from 'zod';

import {
    categoryTitleSchema,
    optionalSlugSchema,
    optionalTextSchema,
} from '@/shared/forms/commonSchemas';

const optionalDisplayOrderSchema = z
    .string()
    .trim()
    .refine((val) => {
        if (val === '') {
            return true;
        }
        const num = Number(val);
        return Number.isInteger(num) && num >= 1 && num <= 9998;
    }, 'Thứ tự hiển thị phải là số nguyên từ 1 đến 9998.');

export const templeGalleryCategorySchema = z.object({
    parent_id: z.string().optional().or(z.literal('')),
    gallery_category_name: categoryTitleSchema,
    slug: optionalSlugSchema,
    description: optionalTextSchema(2000),
    cover_image: z.union([z.instanceof(File), z.string(), z.null()]).optional(),
    remove_cover_image: z.boolean(),
    is_active: z.boolean(),
    display_order: optionalDisplayOrderSchema,
    version: z.number().int().positive().optional(),
});

export type TempleGalleryCategorySchemaValues = z.infer<
    typeof templeGalleryCategorySchema
>;
