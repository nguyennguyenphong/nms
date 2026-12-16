import { Badge, Stack, Text } from '@mantine/core';
import { useMemo } from 'react';

import type { ActivityLogItem } from '@/features/admin/activity-log/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseActivityLogColumnsOptions {
    page: number;
    perPage: number;
}

const ACTION_COLORS: Record<string, string> = {
    create: 'green',
    update: 'blue',
    delete: 'red',
    login: 'teal',
    logout: 'gray',
};

const SEVERITY_COLORS: Record<string, string> = {
    INFO: 'blue',
    WARNING: 'yellow',
    ERROR: 'orange',
    CRITICAL: 'red',
};

export function useActivityLogColumns({
    page,
    perPage,
}: UseActivityLogColumnsOptions): DataTableColumn<ActivityLogItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('activityLog.table.index'),
                width: 68,
                textAlign: 'center',
                render: (_record, index) => (page - 1) * perPage + index + 1,
            },
            {
                accessor: 'created_at',
                title: t('activityLog.table.createdAt'),
                sortable: true,
                width: 170,
                render: (record) => record.created_at || '—',
            },
            {
                accessor: 'username_snapshot',
                title: t('activityLog.table.actor'),
                render: (record) => (
                    <Stack gap={2}>
                        <Text fw={500} size="sm">
                            {record.username_snapshot || t('activityLog.fields.systemActor')}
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
                accessor: 'action',
                title: t('activityLog.table.action'),
                sortable: true,
                width: 120,
                render: (record) => (
                    <Badge
                        variant="light"
                        color={ACTION_COLORS[record.action.toLowerCase()] ?? 'indigo'}
                        size="sm"
                    >
                        {record.action}
                    </Badge>
                ),
            },
            {
                accessor: 'module',
                title: t('activityLog.table.target'),
                sortable: true,
                render: (record) => (
                    <Stack gap={2}>
                        <Text fw={500} size="sm">
                            {record.module}
                        </Text>
                        <Text size="xs" c="dimmed">
                            {record.table_name
                                ? `${record.table_name}${record.record_id ? ` #${record.record_id}` : ''}`
                                : '—'}
                        </Text>
                    </Stack>
                ),
            },
            {
                accessor: 'severity',
                title: t('activityLog.table.severity'),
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
                title: t('activityLog.table.status'),
                sortable: true,
                width: 130,
                render: (record) => (
                    <Badge
                        variant="light"
                        color={record.status === 'success' ? 'green' : 'red'}
                        size="sm"
                    >
                        {record.status === 'success'
                            ? t('activityLog.statuses.success')
                            : t('activityLog.statuses.failed')}
                    </Badge>
                ),
            },
        ],
        [page, perPage, t],
    );
}
