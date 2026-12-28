import { Badge, Group, Stack } from '@mantine/core';

import type { CommentFormValues } from '@/features/admin/comments/components/CommentForm/types';
import type { CommentItem } from '@/features/admin/comments/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, SectionCard, SwitchField, TextField } from '@/shared/ui';

interface CommentModerationSectionProps {
    item?: CommentItem;
    data: CommentFormValues;
    errors: Partial<Record<keyof CommentFormValues, string>>;
    onChange: <K extends keyof CommentFormValues>(
        key: K,
        value: CommentFormValues[K],
    ) => void;
}

export default function CommentModerationSection({
    item,
    data,
    errors,
    onChange,
}: CommentModerationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.commentModerationTitle')}
            description={t('cards.commentModerationDescription')}
        >
            <Stack gap="md">
                <AppGrid>
                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <SwitchField
                            label={t('comments.isApproved')}
                            description={t('comments.isApprovedDescription')}
                            checked={data.is_approved}
                            error={errors.is_approved}
                            onChange={(e) => {
                                const checked = e.currentTarget.checked;
                                onChange('is_approved', checked);
                                if (checked && data.is_spam) {
                                    onChange('is_spam', false);
                                }
                            }}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <SwitchField
                            label={t('comments.isPinned')}
                            description={t('comments.isPinnedDescription')}
                            checked={data.is_pinned}
                            error={errors.is_pinned}
                            onChange={(e) =>
                                onChange('is_pinned', e.currentTarget.checked)
                            }
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 4 }}>
                        <SwitchField
                            label={t('comments.isSpam')}
                            description={t('comments.isSpamDescription')}
                            checked={data.is_spam}
                            error={errors.is_spam}
                            onChange={(e) => {
                                const checked = e.currentTarget.checked;
                                onChange('is_spam', checked);
                                if (checked) {
                                    onChange('is_approved', false);
                                }
                            }}
                        />
                    </AppGrid.Col>
                    {data.is_spam && (
                        <AppGrid.Col span={12}>
                            <TextField
                                label={t('comments.spamReason')}
                                placeholder={t('comments.spamReasonPlaceholder')}
                                value={data.spam_reason}
                                error={errors.spam_reason}
                                onChange={(e) =>
                                    onChange(
                                        'spam_reason',
                                        e.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                    )}
                </AppGrid>

                {item && (item.approved_at || item.approved_by_name) && (
                    <Group gap="xs">
                        {item.approved_by_name && (
                            <Badge variant="light" color="teal">
                                {t('comments.approvedBy')}:{' '}
                                {item.approved_by_name}
                            </Badge>
                        )}
                        {item.approved_at && (
                            <Badge variant="light" color="blue">
                                {t('comments.approvedAt')}: {item.approved_at}
                            </Badge>
                        )}
                    </Group>
                )}
            </Stack>
        </SectionCard>
    );
}
