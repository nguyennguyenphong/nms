import { Link } from '@inertiajs/react';
import { useMemo } from 'react';

import type { TempleRefugePeriodRecord } from '@/features/admin/temple-refuge-periods/types';
import { useTranslation } from '@/shared/i18n';
import { StatusBadge } from '@/shared/ui';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useTempleRefugePeriodColumns(): DataTableColumn<TempleRefugePeriodRecord>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'title',
                title: t('templeRefugePeriods.title'),
                sortable: true,
                toggleable: false,
                width: 240,
                render: (record) => (
                    <Link
                        href={record.urls.show}
                        style={{
                            fontWeight: 600,
                            color: 'var(--mantine-color-blue-6)',
                            textDecoration: 'none',
                        }}
                    >
                        {record.title}
                    </Link>
                ),
            },
            {
                accessor: 'ceremony_date',
                title: t('templeRefugePeriods.ceremonyDate'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 140,
                render: (record) =>
                    record.ceremony_date_formatted ?? record.ceremony_date ?? '-',
            },
            {
                accessor: 'registered_count',
                title: t('templeRefugePeriods.registeredCount'),
                sortable: false,
                toggleable: true,
                defaultToggle: true,
                width: 130,
                textAlign: 'center',
                render: (record) =>
                    record.max_participants !== null
                        ? `${record.registered_count} / ${record.max_participants}`
                        : `${record.registered_count} / ∞`,
            },
            {
                accessor: 'is_open',
                title: t('templeRefugePeriods.portalStatus'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 130,
                render: (record) => (
                    <StatusBadge
                        status={record.is_open ? 'active' : 'inactive'}
                        labels={{
                            active: t('templeRefugePeriods.open'),
                            inactive: t('templeRefugePeriods.closed'),
                        }}
                    />
                ),
            },
            {
                accessor: 'is_active',
                title: t('templeRefugePeriods.status'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 130,
                render: (record) => (
                    <StatusBadge
                        status={record.is_active ? 'active' : 'inactive'}
                        labels={{
                            active: t('templeRefugePeriods.active'),
                            inactive: t('templeRefugePeriods.inactive'),
                        }}
                    />
                ),
            },
        ],
        [t],
    );
}
