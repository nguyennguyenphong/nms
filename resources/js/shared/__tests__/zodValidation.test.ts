import { z } from 'zod';
import { describe, expect, it } from 'vitest';

import {
    baseCategoryFormSchema,
    emailSchema,
    optionalUrlSchema,
    slugSchema,
} from '@/shared/forms/commonSchemas';
import {
    mergeFormErrors,
    validateWithZod,
} from '@/shared/forms/zodValidation';

describe('Zod validation & Laravel dot-notation error mapping', () => {
    it('enforces enterprise category min-5 title and slug rules', () => {
        const invalid = validateWithZod(baseCategoryFormSchema, {
            title: 'abc',
            slug: 'Invalid Slug!',
            status: '',
        });

        expect(invalid.success).toBe(false);
        if (!invalid.success) {
            expect(invalid.errors.title).toBeDefined();
            expect(invalid.errors.slug).toBeDefined();
            expect(invalid.errors.status).toBeDefined();
        }

        const valid = validateWithZod(baseCategoryFormSchema, {
            title: 'Danh mục Pháp âm',
            slug: 'danh-muc-phap-am',
            status: 'active',
        });
        expect(valid.success).toBe(true);
    });

    it('validates emails, slugs, and URLs accurately', () => {
        expect(emailSchema.safeParse('phattu@chua.vn').success).toBe(true);
        expect(emailSchema.safeParse('not-an-email').success).toBe(false);
        expect(slugSchema.safeParse('khoa-tu-mua-he-2026').success).toBe(true);
        expect(optionalUrlSchema.safeParse('https://chua.vn/bai-viet').success).toBe(true);
        expect(optionalUrlSchema.safeParse('javascript:alert(1)').success).toBe(false);
    });

    it('maps nested Laravel validation bags to flat form fields cleanly', () => {
        const schema = z.object({
            nested: z.object({
                code: z.string().min(3, 'Mã tối thiểu 3 ký tự'),
            }),
        });
        const clientResult = validateWithZod(schema, { nested: { code: 'a' } });
        const clientErrors = clientResult.success ? {} : clientResult.errors;

        const merged = mergeFormErrors<{
            meta_title: string;
            images: File[];
            nested: { code: string };
        }>(
            {
                'content_setting.meta_title': 'Meta title quá dài.',
                'images.0': 'Ảnh tải lên không đúng định dạng.',
            },
            clientErrors,
        );

        expect(merged.meta_title).toBe('Meta title quá dài.');
        expect(merged.images).toBe('Ảnh tải lên không đúng định dạng.');
        expect(merged['nested.code']).toBe('Mã tối thiểu 3 ký tự');
    });
});
