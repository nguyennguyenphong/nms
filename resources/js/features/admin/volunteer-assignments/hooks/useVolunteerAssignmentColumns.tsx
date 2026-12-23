import { Link } from '@inertiajs/react';
import { useMemo } from 'react';

import type { VolunteerAssignmentItem } from '@/features/admin/volunteer-assignments/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useVolunteerAssignmentColumns(
    page = 1,
    perPage = 10,
): DataTableColumn<VolunteerAssignmentItem>[] {
    const { t } = useTranslation();

    return useMemo<DataTableColumn<VolunteerAssignmentItem>[]>(
        () => [
            {
                accessor: 'index',
                title: t('table.index'),
                sortable: false,
                toggleable: false,
                width: 64,
                textAlign: 'center',
                render: (_record, index) => (page - 1) * perPage + index + 1,
            },
            {
                accessor: 'task_description',
                title: t('volunteerAssignments.taskDescription'),
                sortable: true,
                toggleable: false,
                render: (record) => (
                    <Link
                        href={record.urls.show}
                        style={{
                            fontWeight: 600,
                            color: 'var(--mantine-color-blue-6)',
                            textDecoration: 'none',
                        }}
                    >
                        {record.task_description || `#${record.id}`}
                    </Link>
                ),
            },
            {
                accessor: 'team_name',
                title: t('volunteerAssignments.team'),
                sortable: false,
                toggleable: false,
                render: (record) => record.team_name || '—',
            },
            {
                accessor: 'buddhist_name',
                title: t('volunteerAssignments.buddhist'),
                sortable: false,
                toggleable: false,
                render: (record) => record.buddhist_name || '—',
            },
        ],
        [page, perPage, t],
    );
}
