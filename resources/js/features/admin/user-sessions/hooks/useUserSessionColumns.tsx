import { Link } from '@inertiajs/react';
import { useMemo } from 'react';

import type { UserSessionItem } from '@/features/admin/user-sessions/types';
import { useTranslation } from '@/shared/i18n';
import { AppBadge, AppGroup, StatusBadge } from '@/shared/ui';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useUserSessionColumns(): DataTableColumn<UserSessionItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'username',
                title: t('userSessions.username'),
                sortable: false,
                toggleable: false,
                width: 220,
                render: (record) => (
                    <AppGroup gap="xs" wrap="nowrap">
                        <Link
                            href={record.urls.show}
                            style={{
                                fontWeight: 600,
                                color: 'var(--mantine-color-blue-6)',
                                textDecoration: 'none',
                            }}
                        >
                            {record.username ?? record.ip_address ?? record.id}
                        </Link>
                        {record.is_current && (
                            <AppBadge color="blue" variant="light" size="xs">
                                {t('userSessions.currentSessionBadge')}
                            </AppBadge>
                        )}
                    </AppGroup>
                ),
            },
            {
                accessor: 'ip_address',
                title: t('userSessions.ipAddress'),
                sortable: false,
                toggleable: true,
                defaultToggle: true,
                width: 140,
                render: (record) => record.ip_address || '-',
            },
            {
                accessor: 'device',
                title: t('userSessions.device'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 120,
                render: (record) => {
                    const dev = record.device ?? 'other';
                    const key = `userSessions.devices.${dev}` as Parameters<
                        typeof t
                    >[0];
                    return t(key);
                },
            },
            {
                accessor: 'is_suspicious',
                title: t('userSessions.securityStatus'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 150,
                render: (record) => (
                    <StatusBadge
                        status={record.is_suspicious ? 'rejected' : 'active'}
                        labels={{
                            rejected: t('userSessions.suspicious'),
                            active: t('userSessions.normal'),
                        }}
                    />
                ),
            },
            {
                accessor: 'last_activity_at',
                title: t('userSessions.lastActivityAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 170,
                render: (record) => record.last_activity_at ?? '-',
            },
        ],
        [t],
    );
}
