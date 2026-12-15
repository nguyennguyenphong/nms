import { Link } from '@inertiajs/react';
import { Anchor, Badge, Group } from '@mantine/core';
import { useMemo } from 'react';

import type { TempleNotificationLog } from '@/features/admin/temple-notification-log/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

interface UseLogAdditionalColumnsProps {
    onView: (log: TempleNotificationLog) => void;
    onDelete: (log: TempleNotificationLog) => void;
}

export default function useLogAdditionalColumns({
    onView,
    onDelete,
}: UseLogAdditionalColumnsProps): DataTableColumn<TempleNotificationLog>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'campaign_title',
                title: t('templeNotificationLog.campaign'),
                sortable: false,
                toggleable: true,
                render: (log) =>
                    log.campaign_title && log.campaign_url ? (
                        <Anchor
                            component={Link}
                            href={log.campaign_url}
                            size="sm"
                            fw={500}
                            onClick={(e) => e.stopPropagation()}
                        >
                            {log.campaign_title}
                        </Anchor>
                    ) : (
                        log.campaign_title || '—'
                    ),
            },
            {
                accessor: 'channel',
                title: t('templeNotificationLog.channel'),
                sortable: true,
                toggleable: true,
                render: (log) => (
                    <Badge size="sm" variant="light" color="indigo">
                        {log.channel_label || log.channel}
                    </Badge>
                ),
            },
            {
                accessor: 'subject',
                title: t('templeNotificationLog.subject'),
                sortable: false,
                toggleable: true,
                render: (log) => log.subject || '—',
            },
            {
                accessor: 'status',
                title: t('templeNotificationLog.status'),
                sortable: true,
                toggleable: true,
                render: (log) => (
                    <StatusBadge
                        status={log.status}
                        labels={{ [log.status]: log.status_label }}
                    />
                ),
            },
            {
                accessor: 'provider',
                title: t('templeNotificationLog.provider'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (log) => log.provider || '—',
            },
            {
                accessor: 'sent_at',
                title: t('templeNotificationLog.sentAt'),
                sortable: true,
                toggleable: true,
                render: (log) => log.sent_at || '—',
            },
            {
                accessor: 'delivered_at',
                title: t('templeNotificationLog.deliveredAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (log) => log.delivered_at || '—',
            },
            {
                accessor: 'created_at',
                title: t('templeNotificationLog.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (log) => log.created_at || '—',
            },
            {
                accessor: 'updated_at',
                title: t('templeNotificationLog.updatedAt'),
                sortable: true,
                toggleable: true,
                render: (log) => log.updated_at || '—',
            },
            {
                accessor: 'actions',
                title: t('templeNotificationLog.actions'),
                textAlign: 'right',
                toggleable: false,
                render: (log) => (
                    <Group justify="flex-end" gap="xs" wrap="nowrap">
                        <AppTooltip
                            label={t('actions.edit')}
                            position="top"
                            withArrow
                        >
                            <AppActionIcon
                                variant="light"
                                title={t('actions.edit')}
                                onClick={() => onView(log)}
                                aria-label={`${t('actions.edit')}: ${log.recipient_email ?? log.id}`}
                            >
                                <Icon name="eye" size={17} />
                            </AppActionIcon>
                        </AppTooltip>

                        <AppTooltip
                            label={t('overlay.tooltip.delete')}
                            position="top"
                            withArrow
                        >
                            <AppActionIcon
                                variant="light"
                                title={t('actions.delete')}
                                onClick={() => onDelete(log)}
                                color="red"
                                aria-label={`${t('actions.delete')}: ${log.recipient_email ?? log.id}`}
                            >
                                <Icon name="trash" size={17} />
                            </AppActionIcon>
                        </AppTooltip>
                    </Group>
                ),
            },
        ],
        [t, onView, onDelete],
    );
}
