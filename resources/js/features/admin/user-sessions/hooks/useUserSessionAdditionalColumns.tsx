import { useMemo } from 'react';

import type { UserSessionItem } from '@/features/admin/user-sessions/types';
import { useTranslation } from '@/shared/i18n';
import { StatusBadge } from '@/shared/ui';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useUserSessionAdditionalColumns(): DataTableColumn<UserSessionItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'email',
                title: t('userSessions.email'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 200,
                render: (record) => record.email || '-',
            },
            {
                accessor: 'is_active',
                title: t('userSessions.sessionState'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (record) => (
                    <StatusBadge
                        status={record.is_active ? 'active' : 'inactive'}
                        labels={{
                            active: t('userSessions.active'),
                            inactive: t('userSessions.revoked'),
                        }}
                    />
                ),
            },
            {
                accessor: 'suspicious_reason',
                title: t('userSessions.suspiciousReason'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 220,
                render: (record) => record.suspicious_reason || '-',
            },
            {
                accessor: 'expires_at',
                title: t('userSessions.expiresAt'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 170,
                render: (record) => record.expires_at ?? '-',
            },
            {
                accessor: 'revoked_at',
                title: t('userSessions.revokedAt'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 170,
                render: (record) => record.revoked_at ?? '-',
            },
        ],
        [t],
    );
}
