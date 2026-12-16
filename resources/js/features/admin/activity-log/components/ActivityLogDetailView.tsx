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

import type { ActivityLogDetail } from '@/features/admin/activity-log/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface ActivityLogDetailViewProps {
    item: ActivityLogDetail;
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

export default function ActivityLogDetailView({
    item,
    backUrl,
}: ActivityLogDetailViewProps) {
    const { t } = useTranslation();

    return (
        <Stack gap="md">
            <FeedbackAlert
                color="blue"
                icon={<Icon name="infoCircle" size={18} />}
                title={t('activityLog.readOnlyNoticeTitle')}
            >
                {t('activityLog.readOnlyNotice')}
            </FeedbackAlert>

            <SectionCard
                title={t('cards.activityLogOverview')}
                description={t('cards.activityLogOverviewDescription')}
            >
                <SimpleGrid cols={{ base: 1, sm: 2, md: 4 }} spacing="md">
                    <InfoField label={t('activityLog.fields.id')} value={`#${item.id}`} />
                    <InfoField
                        label={t('activityLog.fields.createdAt')}
                        value={item.created_at || '—'}
                    />
                    <InfoField
                        label={t('activityLog.fields.actor')}
                        value={
                            item.user_show_url && item.username_snapshot ? (
                                <Anchor component={Link} href={item.user_show_url} size="sm">
                                    {item.username_snapshot}
                                </Anchor>
                            ) : (
                                item.username_snapshot || t('activityLog.fields.systemActor')
                            )
                        }
                    />
                    <InfoField
                        label={t('activityLog.fields.role')}
                        value={item.role_code_snapshot || '—'}
                    />
                    <InfoField label={t('activityLog.fields.module')} value={item.module} />
                    <InfoField
                        label={t('activityLog.fields.action')}
                        value={
                            <Badge variant="light" color="blue" size="sm">
                                {item.action}
                            </Badge>
                        }
                    />
                    <InfoField
                        label={t('activityLog.fields.severity')}
                        value={
                            <Badge variant="outline" color="indigo" size="sm">
                                {item.severity}
                            </Badge>
                        }
                    />
                    <InfoField
                        label={t('activityLog.fields.status')}
                        value={
                            <Badge
                                variant="light"
                                color={item.status === 'success' ? 'green' : 'red'}
                                size="sm"
                            >
                                {item.status === 'success'
                                    ? t('activityLog.statuses.success')
                                    : t('activityLog.statuses.failed')}
                            </Badge>
                        }
                    />
                    <InfoField
                        label={t('activityLog.fields.tableName')}
                        value={item.table_name || '—'}
                    />
                    <InfoField
                        label={t('activityLog.fields.recordId')}
                        value={item.record_id ? `#${item.record_id}` : '—'}
                    />
                    <InfoField
                        label={t('activityLog.fields.modelName')}
                        value={item.model_name || '—'}
                    />
                    <InfoField
                        label={t('activityLog.fields.isSecurityEvent')}
                        value={
                            item.is_security_event
                                ? t('activityLog.fields.yes')
                                : t('activityLog.fields.no')
                        }
                    />
                </SimpleGrid>

                {item.target_summary || item.description ? (
                    <Stack gap="xs" mt="md">
                        {item.target_summary ? (
                            <InfoField
                                label={t('activityLog.fields.targetSummary')}
                                value={item.target_summary}
                            />
                        ) : null}
                        {item.description ? (
                            <InfoField
                                label={t('activityLog.fields.description')}
                                value={item.description}
                            />
                        ) : null}
                    </Stack>
                ) : null}
            </SectionCard>

            <SectionCard
                title={t('cards.activityLogContext')}
                description={t('cards.activityLogContextDescription')}
            >
                <SimpleGrid cols={{ base: 1, sm: 2, md: 3 }} spacing="md">
                    <InfoField
                        label={t('activityLog.fields.ipAddress')}
                        value={item.ip_address || '—'}
                    />
                    <InfoField
                        label={t('activityLog.fields.clientType')}
                        value={item.client_type || '—'}
                    />
                    <InfoField
                        label={t('activityLog.fields.durationMs')}
                        value={item.duration_ms !== null ? `${item.duration_ms} ms` : '—'}
                    />
                    <InfoField
                        label={t('activityLog.fields.method')}
                        value={item.method || '—'}
                    />
                    <InfoField
                        label={t('activityLog.fields.statusCode')}
                        value={item.status_code ?? '—'}
                    />
                    <InfoField
                        label={t('activityLog.fields.url')}
                        value={item.url || '—'}
                    />
                    <InfoField
                        label={t('activityLog.fields.requestId')}
                        value={item.request_id || '—'}
                    />
                    <InfoField
                        label={t('activityLog.fields.traceId')}
                        value={item.trace_id || '—'}
                    />
                    <InfoField
                        label={t('activityLog.fields.spanId')}
                        value={item.span_id || '—'}
                    />
                </SimpleGrid>

                {item.user_agent ? (
                    <Stack mt="md">
                        <InfoField
                            label={t('activityLog.fields.userAgent')}
                            value={item.user_agent}
                        />
                    </Stack>
                ) : null}
            </SectionCard>

            {(item.changed_fields && item.changed_fields.length > 0) ||
            item.old_values ||
            item.new_values ||
            item.diff_data ? (
                <SectionCard
                    title={t('cards.activityLogChanges')}
                    description={t('cards.activityLogChangesDescription')}
                >
                    <Stack gap="md">
                        {item.changed_fields && item.changed_fields.length > 0 ? (
                            <div>
                                <Text size="xs" c="dimmed" mb={6}>
                                    {t('activityLog.fields.changedFields')}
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
                                label={t('activityLog.fields.oldValues')}
                                data={item.old_values}
                            />
                            <JsonBlock
                                label={t('activityLog.fields.newValues')}
                                data={item.new_values}
                            />
                        </SimpleGrid>

                        <JsonBlock
                            label={t('activityLog.fields.diffData')}
                            data={item.diff_data}
                        />
                    </Stack>
                </SectionCard>
            ) : null}

            {item.query_params || item.metadata || item.error_message || item.stack_trace ? (
                <SectionCard
                    title={t('cards.activityLogMetadata')}
                    description={t('cards.activityLogMetadataDescription')}
                >
                    <Stack gap="md">
                        {item.error_message ? (
                            <InfoField
                                label={t('activityLog.fields.errorMessage')}
                                value={item.error_message}
                            />
                        ) : null}
                        <JsonBlock
                            label={t('activityLog.fields.queryParams')}
                            data={item.query_params}
                        />
                        <JsonBlock
                            label={t('activityLog.fields.metadata')}
                            data={item.metadata}
                        />
                        {item.stack_trace ? (
                            <div>
                                <Text size="xs" c="dimmed" mb={4}>
                                    {t('activityLog.fields.stackTrace')}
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
