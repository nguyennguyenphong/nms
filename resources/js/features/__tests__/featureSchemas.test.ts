import { act, renderHook } from '@testing-library/react';
import { beforeEach, describe, expect, it, vi } from 'vitest';

const formPostMock = vi.hoisted(() => vi.fn());
const formPutMock = vi.hoisted(() => vi.fn());
const formStateMock = vi.hoisted(() => ({
    processing: false,
    serverErrors: {} as Record<string, string>,
}));

vi.mock('@inertiajs/react', async () => {
    const React = await import('react');
    return {
        useForm: <T extends Record<string, unknown>>(initial: T) => {
            const [data, setDataState] = React.useState<T>(initial);
            const setData = (
                keyOrUpdater: keyof T | ((prev: T) => T) | T,
                value?: unknown,
            ) => {
                if (typeof keyOrUpdater === 'function') {
                    setDataState(keyOrUpdater as (prev: T) => T);
                } else if (
                    typeof keyOrUpdater === 'object' &&
                    keyOrUpdater !== null
                ) {
                    setDataState(keyOrUpdater as T);
                } else {
                    setDataState((prev) => ({
                        ...prev,
                        [keyOrUpdater]: value,
                    }));
                }
            };
            return {
                data,
                setData,
                setDefaults: vi.fn(),
                transform: vi.fn(),
                clearErrors: vi.fn(),
                reset: vi.fn(),
                isDirty: true,
                processing: formStateMock.processing,
                errors: formStateMock.serverErrors,
                post: formPostMock,
                put: formPutMock,
                patch: vi.fn(),
                delete: vi.fn(),
            };
        },
    };
});

import { retreatCategorySchema } from '@/features/admin/retreat-category/schemas/retreatCategorySchema';
import { templeGallerySchema } from '@/features/admin/temple-gallery/schemas/templeGallerySchema';
import { templeNewsSchema } from '@/features/admin/temple-news/schemas/templeNewsSchema';
import { volunteerAssignmentSchema } from '@/features/admin/volunteer-assignments/schemas/volunteerAssignmentSchema';
import {
    loginSchema,
    refugeRegistrationSchema,
    resetPasswordSchema,
} from '@/features/user/schemas';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

describe('Admin & User Portal feature Zod schemas and form orchestration', () => {
    beforeEach(() => {
        formPostMock.mockReset();
        formPutMock.mockReset();
        formStateMock.processing = false;
        formStateMock.serverErrors = {};
    });

    it('validates Admin module schemas consistently (news, gallery, retreat-category, volunteer-assignments)', () => {
        expect(
            templeNewsSchema.safeParse({
                category_id: '1',
                title: 'Đại lễ Phật Đản PL.2570',
                slug: 'dai-le-phat-dan',
                content: '<p>Nội dung chi tiết</p>',
                status: 'published',
            }).success,
        ).toBe(true);

        // Gallery & Retreat Category enforce min-5 character category/module titles
        expect(
            templeGallerySchema.safeParse({
                gallery_category_id: '2',
                title: 'Ngắn',
                slug: '',
                description: 'Mô tả album',
                status: 'published',
            }).success,
        ).toBe(false);

        expect(
            retreatCategorySchema.safeParse({
                retreat_category_name: 'Khóa tu Mùa Hè',
                slug: 'khoa-tu-mua-he',
                description: 'Dành cho thanh thiếu niên',
                is_active: true,
            }).success,
        ).toBe(true);

        expect(
            volunteerAssignmentSchema.safeParse({
                slug: '',
                team_id: '1',
                buddhist_id: '12',
                task_description: 'Phụ trách hướng dẫn Phật tử tại chánh điện',
                status: 'assigned',
            }).success,
        ).toBe(true);
    });

    it('validates User Portal auth and refuge registration schemas', () => {
        expect(
            loginSchema.safeParse({
                email: '0905123456',
                password: 'password123',
                remember: true,
            }).success,
        ).toBe(true);

        const mismatchedReset = resetPasswordSchema.safeParse({
            password: 'newPassword123',
            password_confirmation: 'different123',
        });
        expect(mismatchedReset.success).toBe(false);

        expect(
            refugeRegistrationSchema.safeParse({
                full_name: 'Nguyễn Văn An',
                gender: 'male',
                date_of_birth: '1995-05-15',
                phone: '0905 123 456',
                email: 'an.nguyen@example.com',
                address: '123 Lê Lợi, Quận 1, TP. Hồ Chí Minh',
                desired_dharma_name: 'Minh Tâm',
                note: '',
            }).success,
        ).toBe(true);
    });

    it('blocks invalid submission, clears field errors on edit, and prevents duplicate submission in useValidatedInertiaForm', () => {
        const { result } = renderHook(() =>
            useValidatedInertiaForm({
                initialValues: {
                    retreat_category_name: 'Ngắn',
                    slug: '',
                    description: '',
                    is_active: true,
                },
                schema: retreatCategorySchema,
            }),
        );

        const submit = result.current.submitWithValidation({
            actionUrl: '/admin/retreat-categories',
            method: 'post',
        });

        // 1. Blocks invalid data before network call
        act(() => {
            submit();
        });
        expect(formPostMock).not.toHaveBeenCalled();
        expect(result.current.errors.retreat_category_name).toBeDefined();

        // 2. Editing the field clears its client validation error immediately
        act(() => {
            result.current.setField(
                'retreat_category_name',
                'Khóa tu Bát Quan Trai',
            );
        });
        expect(result.current.errors.retreat_category_name).toBeUndefined();

        // 3. Valid submission triggers Inertia post
        act(() => {
            result.current.submitWithValidation({
                actionUrl: '/admin/retreat-categories',
                method: 'post',
            })();
        });
        expect(formPostMock).toHaveBeenCalledTimes(1);

        // 4. Duplicate submission while processing is prevented
        formStateMock.processing = true;
        const { result: busyResult } = renderHook(() =>
            useValidatedInertiaForm({
                initialValues: {
                    retreat_category_name: 'Khóa tu Bát Quan Trai',
                    slug: '',
                    description: '',
                    is_active: true,
                },
                schema: retreatCategorySchema,
            }),
        );
        act(() => {
            busyResult.current.submitWithValidation({
                actionUrl: '/admin/retreat-categories',
                method: 'post',
            })();
        });
        expect(formPostMock).toHaveBeenCalledTimes(1);
    });
});
