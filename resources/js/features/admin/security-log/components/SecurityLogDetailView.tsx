import { Link, router } from '@inertiajs/react';
import {
    Anchor,
    Badge,
    Code,
    Group,
    SimpleGrid,
    Stack,
    Text,
} from '@mantine/core';

import type { SecurityLogDetail } from '@/features/admin/security-log/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface SecurityLogDetailViewProps {
    item: SecurityLogDetail;
    backUrl: string;
}

function InfoField({ label, value }: { label: string; value: React.ReactNode }) {
    return (
        <div>
            <Text size="xs" c="dimmed">
                {label}
            </Text>
            <Text size="sm" fw={500} style={{ wordBreak: 'break-word' }}>
                {value ?? '—'}
            </Text>
        </div>
    );
}

function JsonBlock({ label, data }: { label: string; data: unknown }) {
    if (
        data === null ||
        data === undefined ||
        (Array.isArray(data) && data.length === 0) ||
        (typeof data === 'object' && Object.keys(data as object).length === 0)
    ) {
        return null;
    }

    return (
        <div>
            <Text size="xs" c="dimmed" mb={4}>
                {label}
            </Text>
            <Code block style={{ maxHeight: 320, overflow: 'auto' }}>
                {JSON.stringify(data, null, 2)}
            </Code>
        </div>
    );
}

const STATUS_COLORS: Record<SecurityLogDetail['status'], string> = {
    success: 'green',
    failed: 'red',
    suspicious: 'orange',
};

export default function SecurityLogDetailView({
    item,
    backUrl,
}: SecurityLogDetailViewProps) {
    const { t } = useTranslation();

    return (
        <Stack gap="md">
            <FeedbackAlert
                color="blue"
                icon={<Icon name="infoCircle" size={18} />}
                title={t('securityLog.readOnlyNoticeTitle')}
            >
                {t('securityLog.readOnlyNotice')}
            </FeedbackAlert>

            <SectionCard
                title={t('cards.securityLogOverview')}
                description={t('cards.securityLogOverviewDescription')}
            >
                <SimpleGrid cols={{ base: 1, sm: 2, md: 4 }} spacing="md">
                    <InfoField label={t('securityLog.fields.id')} value={`#${item.id}`} />
                    <InfoField
                        label={t('securityLog.fields.createdAt')}
                        value={item.created_at || '—'}
                    />
                    <InfoField
                        label={t('securityLog.fields.targetAccount')}
                        value={item.target_account || '—'}
                    />
                    <InfoField
                        label={t('securityLog.fields.actor')}
                        value={
                            item.user_show_url && item.username_snapshot ? (
                                <Anchor component={Link} href={item.user_show_url} size="sm">
                                    {item.username_snapshot}
                                </Anchor>
                            ) : (
                                item.username_snapshot || t('securityLog.fields.systemActor')
                            )
                        }
                    />
                    <InfoField
                        label={t('securityLog.fields.role')}
                        value={item.role_code_snapshot || '—'}
                    />
                    <InfoField
                        label={t('securityLog.fields.eventType')}
                        value={
                            <Badge variant="light" color="indigo" size="sm">
                                {item.event_type}
                            </Badge>
                        }
                    />
                    <InfoField
                        label={t('securityLog.fields.severity')}
                        value={
                            <Badge variant="outline" color="indigo" size="sm">
                                {item.severity}
                            </Badge>
                        }
                    />
                    <InfoField
                        label={t('securityLog.fields.status')}
                        value={
                            <Badge
                                variant="light"
                                color={STATUS_COLORS[item.status] ?? 'gray'}
                                size="sm"
                            >
                                {t(`securityLog.statuses.${item.status}`)}
                            </Badge>
                        }
                    />
                    <InfoField label={t('securityLog.fields.module')} value={item.module} />
                    <InfoField
                        label={t('securityLog.fields.action')}
                        value={item.action || '—'}
                    />
                    <InfoField
                        label={t('securityLog.fields.tableName')}
                        value={item.table_name || '—'}
                    />
                    <InfoField
                        label={t('securityLog.fields.recordId')}
                        value={item.record_id ? `#${item.record_id}` : '—'}
                    />
                </SimpleGrid>

                {item.target_summary || item.description ? (
                    <Stack gap="xs" mt="md">
                        {item.target_summary ? (
                            <InfoField
                                label={t('securityLog.fields.targetSummary')}
                                value={item.target_summary}
                            />
                        ) : null}
                        {item.description ? (
                            <InfoField
                                label={t('securityLog.fields.description')}
                                value={item.description}
                            />
                        ) : null}
                    </Stack>
                ) : null}
            </SectionCard>

            <SectionCard
                title={t('cards.securityLogContext')}
                description={t('cards.securityLogContextDescription')}
            >
                <SimpleGrid cols={{ base: 1, sm: 2, md: 3 }} spacing="md">
                    <InfoField
                        label={t('securityLog.fields.ipAddress')}
                        value={item.ip_address || '—'}
                    />
                    <InfoField
                        label={t('securityLog.fields.location')}
                        value={item.location || '—'}
                    />
                    <InfoField
                        label={t('securityLog.fields.clientType')}
                        value={item.client_type || '—'}
                    />
                    <InfoField
                        label={t('securityLog.fields.method')}
                        value={item.method || '—'}
                    />
                    <InfoField
                        label={t('securityLog.fields.statusCode')}
                        value={item.status_code ?? '—'}
                    />
                    <InfoField
                        label={t('securityLog.fields.durationMs')}
                        value={item.duration_ms !== null ? `${item.duration_ms} ms` : '—'}
                    />
                    <InfoField
                        label={t('securityLog.fields.url')}
                        value={item.url || '—'}
                    />
                    <InfoField
                        label={t('securityLog.fields.requestId')}
                        value={item.request_id || '—'}
                    />
                    <InfoField
                        label={t('securityLog.fields.traceId')}
                        value={item.trace_id || '—'}
                    />
                </SimpleGrid>

                {item.user_agent ? (
                    <Stack mt="md">
                        <InfoField
                            label={t('securityLog.fields.userAgent')}
                            value={item.user_agent}
                        />
                    </Stack>
                ) : null}
            </SectionCard>

            {(item.changed_fields && item.changed_fields.length > 0) ||
            item.old_data ||
            item.new_data ||
            item.diff_data ? (
                <SectionCard
                    title={t('cards.securityLogChanges')}
                    description={t('cards.securityLogChangesDescription')}
                >
                    <Stack gap="md">
                        {item.changed_fields && item.changed_fields.length > 0 ? (
                            <div>
                                <Text size="xs" c="dimmed" mb={6}>
                                    {t('securityLog.fields.changedFields')}
                                </Text>
                                <Group gap="xs" wrap="wrap">
                                    {item.changed_fields.map((field) => (
                                        <Badge key={field} variant="light" color="teal" size="sm">
                                            {field}
                                        </Badge>
                                    ))}
                                </Group>
                            </div>
                        ) : null}

                        <SimpleGrid cols={{ base: 1, md: 2 }} spacing="md">
                            <JsonBlock
                                label={t('securityLog.fields.oldData')}
                                data={item.old_data}
                            />
                            <JsonBlock
                                label={t('securityLog.fields.newData')}
                                data={item.new_data}
                            />
                        </SimpleGrid>

                        <JsonBlock
                            label={t('securityLog.fields.diffData')}
                            data={item.diff_data}
                        />
                    </Stack>
                </SectionCard>
            ) : null}

            {item.query_params || item.metadata || item.error_message || item.stack_trace ? (
                <SectionCard
                    title={t('cards.securityLogMetadata')}
                    description={t('cards.securityLogMetadataDescription')}
                >
                    <Stack gap="md">
                        {item.error_message ? (
                            <InfoField
                                label={t('securityLog.fields.errorMessage')}
                                value={item.error_message}
                            />
                        ) : null}
                        <JsonBlock
                            label={t('securityLog.fields.queryParams')}
                            data={item.query_params}
                        />
                        <JsonBlock
                            label={t('securityLog.fields.metadata')}
                            data={item.metadata}
                        />
                        {item.stack_trace ? (
                            <div>
                                <Text size="xs" c="dimmed" mb={4}>
                                    {t('securityLog.fields.stackTrace')}
                                </Text>
                                <Code block style={{ maxHeight: 280, overflow: 'auto' }}>
                                    {item.stack_trace}
                                </Code>
                            </div>
                        ) : null}
                    </Stack>
                </SectionCard>
            ) : null}

            <AppActions
                back={{
                    label: t('actions.backToList'),
                    onClick: () => router.visit(backUrl),
                }}
                save={false}
                delete={false}
                scrollTopLabel={t('actions.scrollToTop')}
            />
        </Stack>
    );
}
