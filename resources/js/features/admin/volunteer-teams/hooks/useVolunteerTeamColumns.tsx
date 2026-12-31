import { Link } from '@inertiajs/react';
import { useMemo } from 'react';

import type { VolunteerTeamItem } from '@/features/admin/volunteer-teams/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export function useVolunteerTeamColumns(): DataTableColumn<VolunteerTeamItem>[] {
    const { t } = useTranslation();

    return useMemo<DataTableColumn<VolunteerTeamItem>[]>(
        () => [
            {
                accessor: 'team_name',
                title: t('volunteerTeams.teamName'),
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
                        {record.team_name}
                    </Link>
                ),
            },
        ],
        [t],
    );
}
