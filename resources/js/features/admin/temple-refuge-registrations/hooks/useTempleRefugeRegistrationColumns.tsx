import { Link } from '@inertiajs/react';
import { useMemo } from 'react';

import type { TempleRefugeRegistrationItem } from '@/features/admin/temple-refuge-registrations/types';
import { useTranslation } from '@/shared/i18n';
import { StatusBadge } from '@/shared/ui';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useTempleRefugeRegistrationColumns(): DataTableColumn<TempleRefugeRegistrationItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'full_name',
                title: t('templeRefugeRegistrations.fullName'),
                sortable: true,
                toggleable: false,
                width: 220,
                render: (record) => (
                    <Link
                        href={record.urls.show}
                        style={{
                            fontWeight: 600,
                            color: 'var(--mantine-color-blue-6)',
                            textDecoration: 'none',
                        }}
                    >
                        {record.full_name}
                    </Link>
                ),
            },
            {
                accessor: 'phone',
                title: t('templeRefugeRegistrations.phone'),
                sortable: false,
                toggleable: true,
                defaultToggle: true,
                width: 140,
                render: (record) => record.phone || '-',
            },
            {
                accessor: 'assigned_dharma_name',
                title: t('templeRefugeRegistrations.assignedDharmaName'),
                sortable: false,
                toggleable: true,
                defaultToggle: true,
                width: 160,
                render: (record) => record.assigned_dharma_name || '-',
            },
            {
                accessor: 'ceremony_date',
                title: t('templeRefugeRegistrations.ceremonyDate'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 140,
                render: (record) =>
                    record.ceremony_date_formatted ?? record.ceremony_date ?? '-',
            },
            {
                accessor: 'status',
                title: t('templeRefugeRegistrations.status'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 130,
                render: (record) => (
                    <StatusBadge
                        status={record.status}
                        labels={{
                            pending: t('templeRefugeRegistrations.statuses.pending'),
                            approved: t('templeRefugeRegistrations.statuses.approved'),
                            completed: t('templeRefugeRegistrations.statuses.completed'),
                            cancelled: t('templeRefugeRegistrations.statuses.cancelled'),
                        }}
                    />
                ),
            },
        ],
        [t],
    );
}
