import { Link } from '@inertiajs/react';
import { useMemo } from 'react';

import type { VolunteerTeamMemberItem } from '@/features/admin/volunteer-team-members/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useVolunteerTeamMemberColumns(
    page = 1,
    perPage = 10,
): DataTableColumn<VolunteerTeamMemberItem>[] {
    const { t } = useTranslation();

    return useMemo<DataTableColumn<VolunteerTeamMemberItem>[]>(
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
                accessor: 'buddhist_name',
                title: t('volunteerTeamMembers.buddhist'),
                sortable: false,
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
                        {record.buddhist_name || `#${record.id}`}
                    </Link>
                ),
            },
            {
                accessor: 'team_name',
                title: t('volunteerTeamMembers.team'),
                sortable: false,
                toggleable: false,
                render: (record) => record.team_name || '—',
            },
        ],
        [page, perPage, t],
    );
}
