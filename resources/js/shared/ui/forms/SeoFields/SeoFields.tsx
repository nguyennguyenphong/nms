import {
    Stack,
    TagsInput,
    Group,
    Progress,
} from '@mantine/core';

import { useCallback } from 'react';

import type {
    SeoFieldsProps,
    SeoFieldsValue,
} from '@/shared/ui/forms/SeoFields/SeoFields.types';

import {
    SEO_LIMITS,
    getSeoLengthStatus,
} from '@/shared/ui/forms/SeoFields/SeoFields.utils';
import { Icon } from '@/shared/ui/icons/Icon';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import AppText from '@/shared/ui/typography/AppText';

function SeoFields({
    value,
    onChange,
    disabled = false,
    readOnly = false,
    errors = {},
    showCharacterCount = true,
}: SeoFieldsProps) {
    const updateField = useCallback(
        <K extends keyof SeoFieldsValue>(
            field: K,
            fieldValue: SeoFieldsValue[K],
        ) => {
            onChange({
                ...value,
                [field]: fieldValue,
            });
        },
        [value, onChange],
    );

    const titleStatus = getSeoLengthStatus(
        value.meta_title,
        SEO_LIMITS.title.min,
        SEO_LIMITS.title.max,
    );

    const descriptionStatus = getSeoLengthStatus(
        value.meta_description,
        SEO_LIMITS.description.min,
        SEO_LIMITS.description.max,
    );

    const getStatusColor = (
        status: 'short' | 'optimal' | 'long',
    ) => {
        switch (status) {
            case 'optimal':
                return 'green';

            case 'long':
                return 'red';

            default:
                return 'yellow';
        }
    };

    const getStatusLabel = (
        status: 'short' | 'optimal' | 'long',
    ) => {
        switch (status) {
            case 'optimal':
                return 'Độ dài phù hợp';

            case 'long':
                return 'Vượt quá độ dài khuyến nghị';

            default:
                return 'Nội dung còn ngắn';
        }
    };

    const titleProgress = Math.min(
        (value.meta_title.length / SEO_LIMITS.title.max) * 100,
        100,
    );

    const descriptionProgress = Math.min(
        (value.meta_description.length / SEO_LIMITS.description.max) * 100,
        100,
    );

    return (
        <>
            <Stack gap="md">
                <TextField
                    label="Meta Title"
                    description="Tiêu đề hiển thị trên kết quả tìm kiếm."
                    placeholder="Nhập tiêu đề SEO..."
                    value={value.meta_title}
                    onChange={(event) =>
                        updateField(
                            'meta_title',
                            event.currentTarget.value,
                        )
                    }
                    error={errors.meta_title}
                    disabled={disabled}
                    readOnly={readOnly}
                    maxLength={70}
                />

                {showCharacterCount && (
                    <Stack gap={4}>
                        <Progress
                            value={titleProgress}
                            color={getStatusColor(titleStatus)}
                            size="xs"
                        />

                        <Group justify="space-between">
                            <AppText size="xs" c="dimmed">
                                {getStatusLabel(titleStatus)}
                            </AppText>

                            <AppText size="xs" c="dimmed">
                                {value.meta_title.length}/60 ký tự
                            </AppText>
                        </Group>
                    </Stack>
                )}

                <TextField
                    label="Meta Slug"
                    description="Đường dẫn thân thiện với công cụ tìm kiếm."
                    placeholder="duong-dan-bai-viet"
                    value={value.meta_slug}
                    onChange={(event) =>
                        updateField(
                            'meta_slug',
                            event.currentTarget.value,
                        )
                    }
                    error={errors.meta_slug}
                    disabled={disabled}
                    readOnly={readOnly}
                />

                <TextareaField
                    label="Meta Description"
                    description="Mô tả ngắn gọn nội dung bài viết."
                    placeholder="Nhập mô tả SEO..."
                    value={value.meta_description}
                    onChange={(event) =>
                        updateField(
                            'meta_description',
                            event.currentTarget.value,
                        )
                    }
                    error={errors.meta_description}
                    disabled={disabled}
                    readOnly={readOnly}
                    minRows={4}
                    maxRows={8}
                    autosize
                />

                {showCharacterCount && (
                    <Stack gap={4}>
                        <Progress
                            value={descriptionProgress}
                            color={getStatusColor(descriptionStatus)}
                            size="xs"
                        />

                        <Group justify="space-between">
                            <AppText size="xs" c="dimmed">
                                {getStatusLabel(descriptionStatus)}
                            </AppText>

                            <AppText size="xs" c="dimmed">
                                {value.meta_description.length}/160 ký tự
                            </AppText>
                        </Group>
                    </Stack>
                )}

                <TagsInput
                    label="Meta Keywords"
                    description="Nhập từ khóa và nhấn Enter để thêm."
                    placeholder="Nhập từ khóa..."
                    value={value.meta_keywords}
                    onChange={(keywords) =>
                        updateField('meta_keywords', keywords)
                    }
                    error={errors.meta_keywords}
                    disabled={disabled}
                    readOnly={readOnly}
                    clearable
                    splitChars={[',']}
                />

                <TextField
                    label="Canonical URL"
                    description="URL chuẩn được công cụ tìm kiếm ưu tiên lập chỉ mục."
                    placeholder="https://example.com/bai-viet"
                    leftSection={<Icon name="world" size={16} />}
                    value={value.canonical_url}
                    onChange={(event) =>
                        updateField(
                            'canonical_url',
                            event.currentTarget.value,
                        )
                    }
                    error={errors.canonical_url}
                    disabled={disabled}
                    readOnly={readOnly}
                />
            </Stack>
        </>
    );
}

export default SeoFields;
