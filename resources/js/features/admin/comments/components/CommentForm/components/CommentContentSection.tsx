import { Stack } from '@mantine/core';

import type { CommentFormValues } from '@/features/admin/comments/components/CommentForm/types';
import type { SelectOption } from '@/features/admin/comments/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    NumberField,
    SectionCard,
    SelectField,
    TextareaField,
} from '@/shared/ui';

interface CommentContentSectionProps {
    data: CommentFormValues;
    errors: Partial<Record<keyof CommentFormValues, string>>;
    userOptions: SelectOption[];
    targetTypeOptions: SelectOption[];
    onChange: <K extends keyof CommentFormValues>(
        key: K,
        value: CommentFormValues[K],
    ) => void;
}

export default function CommentContentSection({
    data,
    errors,
    userOptions,
    targetTypeOptions,
    onChange,
}: CommentContentSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.commentContentTitle')}
            description={t('cards.commentContentDescription')}
        >
            <Stack gap="md">
                <AppGrid>
                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <SelectField
                            required
                            label={t('comments.targetType')}
                            placeholder={t('comments.targetTypePlaceholder')}
                            data={targetTypeOptions}
                            value={data.commentable_type}
                            error={errors.commentable_type}
                            onChange={(val) =>
                                onChange(
                                    'commentable_type',
                                    val ?? 'temple_news',
                                )
                            }
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <NumberField
                            required
                            label={t('comments.targetId')}
                            placeholder={t('comments.targetIdPlaceholder')}
                            min={1}
                            value={data.commentable_id}
                            error={errors.commentable_id}
                            onChange={(v) =>
                                onChange('commentable_id', Number(v || 1))
                            }
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <SelectField
                            searchable
                            clearable
                            label={t('comments.user')}
                            placeholder={t('comments.userPlaceholder')}
                            data={userOptions}
                            value={data.user_id || null}
                            error={errors.user_id}
                            onChange={(v) => onChange('user_id', v ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={12}>
                        <TextareaField
                            required
                            autoFocus
                            autosize
                            minRows={4}
                            label={t('comments.content')}
                            placeholder={t('comments.contentPlaceholder')}
                            value={data.content}
                            error={errors.content}
                            onChange={(e) =>
                                onChange('content', e.currentTarget.value)
                            }
                        />
                    </AppGrid.Col>
                </AppGrid>
            </Stack>
        </SectionCard>
    );
}
