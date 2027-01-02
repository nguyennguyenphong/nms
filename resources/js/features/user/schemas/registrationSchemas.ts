import { z } from 'zod';

import {
    emailSchema,
    optionalEmailSchema,
    optionalTextSchema,
} from '@/shared/forms/commonSchemas';

export const VIETNAMESE_PHONE_REGEX = /^(?:0|\+84)[0-9\s.-]{8,13}$/;

export const requiredPhoneSchema = z
    .string()
    .trim()
    .min(1, 'Vui lòng nhập số điện thoại liên hệ.')
    .regex(
        VIETNAMESE_PHONE_REGEX,
        'Số điện thoại không hợp lệ (ví dụ: 0905 123 456).',
    );

export const optionalPhoneSchema = z
    .string()
    .trim()
    .max(25, 'Số điện thoại tối đa 25 ký tự.')
    .refine(
        (val) => val === '' || VIETNAMESE_PHONE_REGEX.test(val),
        'Số điện thoại không hợp lệ (ví dụ: 0905 123 456).',
    )
    .optional()
    .or(z.literal(''));

export const refugeRegistrationSchema = z.object({
    full_name: z
        .string()
        .trim()
        .min(2, 'Vui lòng nhập họ và tên đầy đủ (tối thiểu 2 ký tự).')
        .max(255, 'Họ và tên tối đa 255 ký tự.'),
    gender: z.string().trim().min(1, 'Vui lòng chọn giới tính.'),
    date_of_birth: z.string().trim().min(1, 'Vui lòng chọn ngày sinh.'),
    phone: requiredPhoneSchema,
    email: optionalEmailSchema,
    address: z
        .string()
        .trim()
        .min(5, 'Vui lòng nhập địa chỉ liên hệ cụ thể (tối thiểu 5 ký tự).')
        .max(500, 'Địa chỉ tối đa 500 ký tự.'),
    desired_dharma_name: optionalTextSchema(255),
    note: optionalTextSchema(1000),
});

export type RefugeRegistrationFormValues = z.infer<
    typeof refugeRegistrationSchema
>;

export const volunteerRegistrationSchema = z.object({
    team_id: z.string().trim().min(1, 'Vui lòng chọn ban phụng sự.'),
    full_name: z
        .string()
        .trim()
        .min(2, 'Vui lòng nhập họ và tên đầy đủ (tối thiểu 2 ký tự).')
        .max(255, 'Họ và tên tối đa 255 ký tự.'),
    dharma_name: optionalTextSchema(255),
    gender: z.string().trim().min(1, 'Vui lòng chọn giới tính.'),
    date_of_birth: optionalTextSchema(50),
    address: optionalTextSchema(500),
    volunteer_skills: optionalTextSchema(1000),
});

export type VolunteerRegistrationFormValues = z.infer<
    typeof volunteerRegistrationSchema
>;

export const retreatQuickRegistrationSchema = z.object({
    full_name: z
        .string()
        .trim()
        .min(2, 'Vui lòng nhập họ và tên (tối thiểu 2 ký tự).')
        .max(255, 'Họ và tên tối đa 255 ký tự.'),
    dharma_name: optionalTextSchema(255),
    phone: requiredPhoneSchema,
    note: optionalTextSchema(1000),
});

export type RetreatQuickRegistrationValues = z.infer<
    typeof retreatQuickRegistrationSchema
>;

export const faqQuestionSchema = z.object({
    asker_name: z
        .string()
        .trim()
        .min(2, 'Vui lòng nhập họ tên hoặc Pháp danh.')
        .max(255, 'Họ tên tối đa 255 ký tự.'),
    asker_email: emailSchema,
    category: z.string().trim().min(1, 'Vui lòng chọn chủ đề câu hỏi.'),
    question: z
        .string()
        .trim()
        .min(10, 'Nội dung câu hỏi cần ít nhất 10 ký tự.')
        .max(2000, 'Nội dung câu hỏi tối đa 2000 ký tự.'),
});

export type FaqQuestionFormValues = z.infer<typeof faqQuestionSchema>;

export const prayerRequestSchema = z.object({
    prayer_type: z.string().trim().min(1, 'Vui lòng chọn loại sớ nguyện cầu.'),
    requester_name: z
        .string()
        .trim()
        .min(2, 'Vui lòng nhập họ tên tín chủ phát tâm.')
        .max(255, 'Họ tên tối đa 255 ký tự.'),
    phone: optionalPhoneSchema,
    target_names: z
        .string()
        .trim()
        .min(2, 'Vui lòng nhập danh sách tên cầu nguyện / hồi hướng.')
        .max(2000, 'Danh sách tối đa 2000 ký tự.'),
    wish_content: optionalTextSchema(1000),
});

export type PrayerRequestFormValues = z.infer<typeof prayerRequestSchema>;

export const newsCommentSchema = z.object({
    content: z
        .string()
        .trim()
        .min(3, 'Nội dung bình luận cần ít nhất 3 ký tự.')
        .max(1000, 'Nội dung bình luận tối đa 1000 ký tự.'),
});

export type NewsCommentFormValues = z.infer<typeof newsCommentSchema>;

export const newsletterSchema = z.object({
    email: emailSchema,
});

export type NewsletterFormValues = z.infer<typeof newsletterSchema>;
