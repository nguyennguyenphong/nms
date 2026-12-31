import { Link } from '@inertiajs/react';
import { Badge, Group, Paper, Stack, Text } from '@mantine/core';

import { commentReplySchema } from '@/features/admin/comments/schemas/commentsSchema';
import type { CommentItem } from '@/features/admin/comments/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';
import { useTranslation } from '@/shared/i18n';
import { SectionCard, TextareaField } from '@/shared/ui';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';

interface CommentReplySectionProps {
    item: CommentItem;
    replyUrl: string;
}

export default function CommentReplySection({
    item,
    replyUrl,
}: CommentReplySectionProps) {
    const { t } = useTranslation();
    const form = useValidatedInertiaForm({
        initialValues: {
            reply_content: '',
        },
        schema: commentReplySchema,
    });

    const replies = item.replies ?? [];

    const submitReply = form.submitWithValidation({
        actionUrl: replyUrl,
        method: 'post',
        visitOptions: {
            preserveScroll: true,
            onSuccess: () => form.reset('reply_content'),
        },
    });

    return (
        <SectionCard
            title={t('cards.commentReplyTitle')}
            description={t('cards.commentReplyDescription')}
        >
            <Stack gap="md">
                <Text size="sm" fw={600}>
                    {t('comments.repliesTitle', {
                        count: String(replies.length),
                    })}
                </Text>

                {replies.length === 0 ? (
                    <Text size="sm" c="dimmed">
                        {t('comments.noReplies')}
                    </Text>
                ) : (
                    <Stack gap="xs">
                        {replies.map((reply) => (
                            <Paper key={reply.id} withBorder p="sm" radius="md">
                                <Group justify="space-between" mb={4}>
                                    <Group gap="xs">
                                        <Text size="sm" fw={600}>
                                            {reply.user_name || '-'}
                                        </Text>
                                        <Badge
                                            size="xs"
                                            color={
                                                reply.is_approved
                                                    ? 'green'
                                                    : 'orange'
                                            }
                                            variant="light"
                                        >
                                            {reply.is_approved
                                                ? t('comments.statusApproved')
                                                : t('comments.statusPending')}
                                        </Badge>
                                    </Group>
                                    <Group gap="xs">
                                        {reply.created_at && (
                                            <Text size="xs" c="dimmed">
                                                {reply.created_at}
                                            </Text>
                                        )}
                                        <Link
                                            href={reply.urls.show}
                                            style={{
                                                fontSize: '12px',
                                                color: 'var(--mantine-color-blue-6)',
                                                textDecoration: 'none',
                                            }}
                                        >
                                            {t('actions.view')}
                                        </Link>
                                    </Group>
                                </Group>
                                <Text size="sm">{reply.content}</Text>
                            </Paper>
                        ))}
                    </Stack>
                )}

                <form onSubmit={submitReply}>
                    <Stack gap="sm">
                        <TextareaField
                            required
                            autosize
                            minRows={3}
                            label={t('comments.replyLabel')}
                            placeholder={t('comments.replyPlaceholder')}
                            value={form.data.reply_content}
                            error={form.errors.reply_content}
                            onChange={(e) =>
                                form.setField(
                                    'reply_content',
                                    e.currentTarget.value,
                                )
                            }
                        />
                        <Group justify="flex-end">
                            <AppButton
                                type="submit"
                                loading={form.processing}
                                leftSection={
                                    <Icon name="messageDots" size={16} />
                                }
                            >
                                {t('comments.replySubmit')}
                            </AppButton>
                        </Group>
                    </Stack>
                </form>
            </Stack>
        </SectionCard>
    );
}
