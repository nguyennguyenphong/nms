import { Link, router } from '@inertiajs/react';
import { Anchor, Badge, Box, Grid, Stack, Text } from '@mantine/core';
import type { ReactNode } from 'react';

import type {
    LogUrls,
    TempleNotificationLog,
} from '@/features/admin/temple-notification-log/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export interface TempleNotificationLogShowProps {
    item: TempleNotificationLog;
    urls: LogUrls & { deleteConfirmation: string };
}

function DetailField({
    label,
    children,
}: {
    label: string;
    children: ReactNode;
}) {
    return (
        <Stack gap={4}>
            <Text size="xs" fw={600} c="dimmed">
                {label}
            </Text>
            <Box>{children}</Box>
        </Stack>
    );
}

export default function TempleNotificationLogShowPage({
    item,
    urls,
}: TempleNotificationLogShowProps) {
    const { t } = useTranslation();
    const displayName =
        item.recipient_email || item.recipient_phone || `#${item.id}`;

    return (
        <AdminLayout
            title={t('layout.sidebar.showNotificationLogTitle', {
                name: displayName,
            })}
        >
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeNotificationLogTitle')}
                    description={t(
                        'pageHeader.templeNotificationLogDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeNotificationLog',
                            ),
                            href: urls.index,
                        },
                        { label: displayName },
                    ]}
                />

                {item.error_message && (
                    <FeedbackAlert
                        color="red"
                        icon={<Icon name="alertTriangle" size={18} />}
                        title={t('templeNotificationLog.errorMessage')}
                    >
                        {item.error_message}
                    </FeedbackAlert>
                )}

                <SectionCard
                    title={t('cards.logInformation')}
                    description={t('cards.logInformationDescription')}
                >
                    <Grid>
                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <DetailField
                                label={t('templeNotificationLog.campaign')}
                            >
                                {item.campaign_title && item.campaign_url ? (
                                    <Anchor
                                        component={Link}
                                        href={item.campaign_url}
                                        size="sm"
                                        fw={500}
                                    >
                                        {item.campaign_title}
                                    </Anchor>
                                ) : (
                                    <Text size="sm">
                                        {item.campaign_title || '—'}
                                    </Text>
                                )}
                            </DetailField>
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <DetailField
                                label={t('templeNotificationLog.status')}
                            >
                                <StatusBadge
                                    status={item.status}
                                    labels={{
                                        [item.status]: item.status_label,
                                    }}
                                />
                            </DetailField>
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <DetailField
                                label={t(
                                    'templeNotificationLog.recipientEmail',
                                )}
                            >
                                <Text size="sm">
                                    {item.recipient_email || '—'}
                                </Text>
                            </DetailField>
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <DetailField
                                label={t(
                                    'templeNotificationLog.recipientPhone',
                                )}
                            >
                                <Text size="sm">
                                    {item.recipient_phone || '—'}
                                </Text>
                            </DetailField>
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <DetailField
                                label={t('templeNotificationLog.channel')}
                            >
                                <Badge
                                    size="sm"
                                    variant="light"
                                    color="indigo"
                                >
                                    {item.channel_label || item.channel}
                                </Badge>
                            </DetailField>
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <DetailField
                                label={t('templeNotificationLog.provider')}
                            >
                                <Text size="sm">
                                    {item.provider || '—'}
                                    {item.provider_message_id
                                        ? ` (${item.provider_message_id})`
                                        : ''}
                                </Text>
                            </DetailField>
                        </Grid.Col>

                        <Grid.Col span={12}>
                            <DetailField
                                label={t('templeNotificationLog.subject')}
                            >
                                <Text size="sm" fw={500}>
                                    {item.subject || '—'}
                                </Text>
                            </DetailField>
                        </Grid.Col>

                        <Grid.Col span={12}>
                            <DetailField
                                label={t('templeNotificationLog.content')}
                            >
                                <Box
                                    p="sm"
                                    style={{
                                        border: '1px solid var(--mantine-color-gray-3)',
                                        borderRadius:
                                            'var(--mantine-radius-md)',
                                        backgroundColor:
                                            'var(--mantine-color-gray-0)',
                                    }}
                                >
                                    <Text
                                        size="sm"
                                        style={{ whiteSpace: 'pre-wrap' }}
                                    >
                                        {item.content || '—'}
                                    </Text>
                                </Box>
                            </DetailField>
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, sm: 6, md: 3 }}>
                            <DetailField
                                label={t('templeNotificationLog.sentAt')}
                            >
                                <Text size="sm">{item.sent_at || '—'}</Text>
                            </DetailField>
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, sm: 6, md: 3 }}>
                            <DetailField
                                label={t('templeNotificationLog.deliveredAt')}
                            >
                                <Text size="sm">
                                    {item.delivered_at || '—'}
                                </Text>
                            </DetailField>
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, sm: 6, md: 3 }}>
                            <DetailField
                                label={t('templeNotificationLog.openedAt')}
                            >
                                <Text size="sm">{item.opened_at || '—'}</Text>
                            </DetailField>
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, sm: 6, md: 3 }}>
                            <DetailField
                                label={t('templeNotificationLog.clickedAt')}
                            >
                                <Text size="sm">{item.clicked_at || '—'}</Text>
                            </DetailField>
                        </Grid.Col>
                    </Grid>
                </SectionCard>

                <AppActions
                    back={{ href: urls.index, label: t('actions.back') }}
                    save={false}
                    delete={{
                        show: true,
                        label: t('actions.delete'),
                        onClick: () => router.visit(urls.deleteConfirmation),
                    }}
                />
            </Stack>
        </AdminLayout>
    );
}
