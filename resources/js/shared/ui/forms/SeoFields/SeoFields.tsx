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
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import AppText from '@/shared/ui/typography/AppText';
import { useTranslation } from "@/shared/i18n";

function SeoFields({
    value,
    onChange,
    disabled = false,
    readOnly = false,
    errors = {},
    showCharacterCount = true,
}: SeoFieldsProps) {
    const { t } = useTranslation();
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
                return t("validation.lengthOptimal");

            case 'long':
                return t("validation.lengthTooLong");

            default:
                return t("validation.lengthTooShort");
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
                    label={t("input.labels.metaTitle")}
                    description={t("input.helptexts.metaTitle")}
                    placeholder={t("input.placeholders.metaTitle")}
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
                                {value.meta_title.length}/{SEO_LIMITS.title.max} {t("validation.characters")}
                            </AppText>
                        </Group>
                    </Stack>
                )}

                <TextField
                    label={t("input.labels.metaSlug")}
                    description={t("input.helptexts.metaSlug")}
                    placeholder={t("input.placeholders.metaSlug")}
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
                    label={t("input.labels.metaDescription")}
                    description={t("input.helptexts.metaDescription")}
                    placeholder={t("input.placeholders.metaDescription")}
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
                                {value.meta_description.length}/{SEO_LIMITS.description.max} {t("validation.characters")}
                            </AppText>
                        </Group>
                    </Stack>
                )}

                <TagsInput
                    label={t("input.labels.metaKeywords")}
                    description={t("input.helptexts.metaKeywords")}
                    placeholder={t("input.placeholders.metaKeywords")}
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
                    label={t("input.labels.canonicalUrl")}
                    description={t("input.helptexts.canonicalUrl")}
                    placeholder={t("input.placeholders.canonicalUrl")}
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
