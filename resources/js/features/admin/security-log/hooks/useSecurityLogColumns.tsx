import { Badge, Stack, Text } from '@mantine/core';
import { useMemo } from 'react';

import type { SecurityLogItem } from '@/features/admin/security-log/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseSecurityLogColumnsOptions {
    page: number;
    perPage: number;
}

const SEVERITY_COLORS: Record<string, string> = {
    INFO: 'blue',
    WARNING: 'yellow',
    ERROR: 'orange',
    CRITICAL: 'red',
};

const STATUS_COLORS: Record<SecurityLogItem['status'], string> = {
    success: 'green',
    failed: 'red',
    suspicious: 'orange',
};

export function useSecurityLogColumns({
    page,
    perPage,
}: UseSecurityLogColumnsOptions): DataTableColumn<SecurityLogItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('securityLog.table.index'),
                width: 68,
                textAlign: 'center',
                render: (_record, index) => (page - 1) * perPage + index + 1,
            },
            {
                accessor: 'created_at',
                title: t('securityLog.table.createdAt'),
                sortable: true,
                width: 170,
                render: (record) => record.created_at || '—',
            },
            {
                accessor: 'target_account',
                title: t('securityLog.table.actor'),
                render: (record) => (
                    <Stack gap={2}>
                        <Text fw={500} size="sm">
                            {record.target_account ||
                                record.username_snapshot ||
                                t('securityLog.fields.systemActor')}
                        </Text>
                        {record.role_code_snapshot ? (
                            <Text size="xs" c="dimmed">
                                {record.role_code_snapshot}
                            </Text>
                        ) : null}
                    </Stack>
                ),
            },
            {
                accessor: 'event_type',
                title: t('securityLog.table.eventType'),
                sortable: true,
                width: 165,
                render: (record) => (
                    <Badge variant="light" color="indigo" size="sm">
                        {record.event_type}
                    </Badge>
                ),
            },
            {
                accessor: 'module',
                title: t('securityLog.table.target'),
                render: (record) => (
                    <Stack gap={2}>
                        <Text fw={500} size="sm">
                            {record.module}
                        </Text>
                        <Text size="xs" c="dimmed">
                            {record.action || '—'}
                        </Text>
                    </Stack>
                ),
            },
            {
                accessor: 'severity',
                title: t('securityLog.table.severity'),
                sortable: true,
                width: 115,
                render: (record) => (
                    <Badge
                        variant="outline"
                        color={SEVERITY_COLORS[record.severity] ?? 'gray'}
                        size="sm"
                    >
                        {record.severity}
                    </Badge>
                ),
            },
            {
                accessor: 'status',
                title: t('securityLog.table.status'),
                sortable: true,
                width: 130,
                render: (record) => (
                    <Badge
                        variant="light"
                        color={STATUS_COLORS[record.status] ?? 'gray'}
                        size="sm"
                    >
                        {t(`securityLog.statuses.${record.status}`)}
                    </Badge>
                ),
            },
        ],
        [page, perPage, t],
    );
}
