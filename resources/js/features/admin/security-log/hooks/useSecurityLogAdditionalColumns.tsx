import { router } from '@inertiajs/react';
import { Group } from '@mantine/core';
import { useMemo } from 'react';

import type { SecurityLogItem } from '@/features/admin/security-log/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

export function useSecurityLogAdditionalColumns(): DataTableColumn<SecurityLogItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'ip_address',
                title: t('securityLog.table.ipAddress'),
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (record) => record.ip_address || '—',
            },
            {
                accessor: 'location',
                title: t('securityLog.table.location'),
                toggleable: true,
                defaultToggle: false,
                width: 160,
                render: (record) => record.location || '—',
            },
            {
                accessor: 'description',
                title: t('securityLog.table.description'),
                toggleable: true,
                defaultToggle: false,
                width: 240,
                render: (record) => record.description || '—',
            },
            {
                accessor: 'method',
                title: t('securityLog.table.method'),
                toggleable: true,
                defaultToggle: false,
                width: 90,
                render: (record) => record.method || '—',
            },
            {
                accessor: 'status_code',
                title: t('securityLog.table.statusCode'),
                toggleable: true,
                defaultToggle: false,
                width: 90,
                textAlign: 'center',
                render: (record) => record.status_code ?? '—',
            },
            {
                accessor: 'duration_ms',
                title: t('securityLog.table.durationMs'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 130,
                textAlign: 'right',
                render: (record) =>
                    record.duration_ms !== null ? `${record.duration_ms} ms` : '—',
            },
            {
                accessor: 'request_id',
                title: t('securityLog.table.requestId'),
                toggleable: true,
                defaultToggle: false,
                width: 220,
                render: (record) => record.request_id || '—',
            },
            {
                accessor: 'actions',
                title: t('securityLog.table.actions'),
                width: 84,
                textAlign: 'center',
                toggleable: false,
                render: (record) => (
                    <Group gap="xs" justify="center" wrap="nowrap">
                        <AppTooltip label={t('actions.view')}>
                            <AppActionIcon
                                variant="light"
                                color="blue"
                                aria-label={t('actions.view')}
                                onClick={() => router.visit(record.urls.show)}
                            >
                                <Icon name="eye" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                    </Group>
                ),
            },
        ],
        [t],
    );
}
