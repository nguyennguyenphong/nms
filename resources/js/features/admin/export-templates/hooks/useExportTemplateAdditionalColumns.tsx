import { useMemo } from 'react';

import type { ExportTemplateItem } from '@/features/admin/export-templates/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useExportTemplateAdditionalColumns(): DataTableColumn<ExportTemplateItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'model_type',
                title: t('exportTemplates.model'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 210,
                render: (record) => record.model_type || '-',
            },
            {
                accessor: 'paper_size',
                title: t('exportTemplates.paperSize'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 110,
                render: (record) => record.paper_size || '-',
            },
            {
                accessor: 'orientation',
                title: t('exportTemplates.orientation'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (record) => record.orientation || '-',
            },
            {
                accessor: 'description',
                title: t('exportTemplates.description'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 240,
                render: (record) => record.description || '-',
            },
            {
                accessor: 'created_by_name',
                title: t('exportTemplates.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.created_by_name ?? '-',
            },
            {
                accessor: 'updated_by_name',
                title: t('exportTemplates.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.updated_by_name ?? '-',
            },
        ],
        [t],
    );
}
