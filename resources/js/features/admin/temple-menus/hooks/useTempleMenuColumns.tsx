import { Link } from '@inertiajs/react';
import type { DataTableColumn } from 'mantine-datatable';
import { useMemo } from 'react';

import type { TempleMenuItem } from '@/features/admin/temple-menus/types';
import { useTranslation } from '@/shared/i18n';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';

export function useTempleMenuColumns(): DataTableColumn<TempleMenuItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'title',
                title: t('templeMenus.title'),
                sortable: true,
                render: (record) => (
                    <Link
                        href={record.urls.show}
                        style={{
                            fontWeight: 600,
                            color: 'var(--mantine-color-blue-6)',
                            textDecoration: 'none',
                        }}
                    >
                        {String(record.title ?? `#${record.id}`)}
                    </Link>
                ),
            },
            {
                accessor: 'is_active',
                title: t('templeMenus.status'),
                sortable: true,
                width: 130,
                render: (record) => (
                    <StatusBadge
                        status={record.is_active ? 'active' : 'inactive'}
                        labels={{
                            active: t('templeMenus.active'),
                            inactive: t('templeMenus.inactive'),
                        }}
                    />
                ),
            },
        ],
        [t],
    );
}
