import { Link } from '@inertiajs/react';
import { useMemo } from 'react';

import type { ExportTemplateItem } from '@/features/admin/export-templates/types';
import { useTranslation } from '@/shared/i18n';
import { AppBadge, StatusBadge } from '@/shared/ui';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useExportTemplateColumns(): DataTableColumn<ExportTemplateItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'name',
                title: t('exportTemplates.name'),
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
                        {record.name}
                    </Link>
                ),
            },
            {
                accessor: 'slug',
                title: t('exportTemplates.slug'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 220,
                render: (record) => record.slug || '-',
            },
            {
                accessor: 'type',
                title: t('exportTemplates.type'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 150,
                render: (record) => {
                    const key = `exportTemplates.types.${record.type}` as Parameters<typeof t>[0];
                    return <AppBadge variant="light">{t(key)}</AppBadge>;
                },
            },
            {
                accessor: 'is_active',
                title: t('exportTemplates.status'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 130,
                render: (record) => (
                    <StatusBadge
                        status={record.is_active ? 'active' : 'inactive'}
                        labels={{
                            active: t('exportTemplates.active'),
                            inactive: t('exportTemplates.inactive'),
                        }}
                    />
                ),
            },
        ],
        [t],
    );
}
