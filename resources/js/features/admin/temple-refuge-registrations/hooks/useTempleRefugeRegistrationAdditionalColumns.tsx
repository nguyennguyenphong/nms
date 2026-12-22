import { useMemo } from 'react';

import type { TempleRefugeRegistrationItem } from '@/features/admin/temple-refuge-registrations/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useTempleRefugeRegistrationAdditionalColumns(): DataTableColumn<TempleRefugeRegistrationItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'period_title',
                title: t('templeRefugeRegistrations.period'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 200,
                render: (record) => record.period_title || '-',
            },
            {
                accessor: 'desired_dharma_name',
                title: t('templeRefugeRegistrations.desiredDharmaName'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 160,
                render: (record) => record.desired_dharma_name || '-',
            },
            {
                accessor: 'certificate_number',
                title: t('templeRefugeRegistrations.certificateNumber'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (record) => record.certificate_number || '-',
            },
            {
                accessor: 'email',
                title: t('templeRefugeRegistrations.email'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 200,
                render: (record) => record.email || '-',
            },
            {
                accessor: 'created_by_name',
                title: t('common.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (record) => record.created_by_name ?? '-',
            },
            {
                accessor: 'updated_by_name',
                title: t('common.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (record) => record.updated_by_name ?? '-',
            },
        ],
        [t],
    );
}
