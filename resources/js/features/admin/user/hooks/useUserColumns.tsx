import { Badge } from '@mantine/core';
import { useMemo } from 'react';

import type { UserItem } from '@/features/admin/user/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import AppText from '@/shared/ui/typography/AppText';

export function useUserColumns(): DataTableColumn<UserItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'username',
                title: t('user.table.username'),
                sortable: true,
                toggleable: false,
                render: (row) => (
                    <AppText fw={600} size="sm" truncate>
                        {row.username}
                    </AppText>
                ),
            },
            {
                accessor: 'email',
                title: t('user.table.email'),
                sortable: true,
                toggleable: false,
                render: (row) => (
                    <AppText size="sm" truncate>
                        {row.email}
                    </AppText>
                ),
            },
            {
                accessor: 'is_active',
                title: t('user.table.isActive'),
                sortable: true,
                toggleable: false,
                width: 150,
                render: (row) => {
                    const isLocked = Boolean(
                        row.locked_until && new Date(row.locked_until) > new Date(),
                    );

                    if (isLocked) {
                        return (
                            <Badge variant="light" color="orange" size="sm">
                                {t('user.statuses.locked')}
                            </Badge>
                        );
                    }

                    return (
                        <Badge
                            variant="light"
                            color={row.is_active ? 'green' : 'gray'}
                            size="sm"
                        >
                            {row.is_active
                                ? t('user.statuses.active')
                                : t('user.statuses.inactive')}
                        </Badge>
                    );
                },
            },
        ],
        [t],
    );
}
