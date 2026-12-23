import { router } from '@inertiajs/react';
import { useMemo } from 'react';

import type { VolunteerTeamItem } from '@/features/admin/volunteer-teams/types';
import { useTranslation } from '@/shared/i18n';
import { AppGroup, StatusBadge } from '@/shared/ui';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

export function useVolunteerTeamAdditionalColumns(): DataTableColumn<VolunteerTeamItem>[] {
    const { t } = useTranslation();

    return useMemo<DataTableColumn<VolunteerTeamItem>[]>(
        () => [
            {
                accessor: 'slug',
                title: t('volunteerTeams.slug'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.slug || '—',
            },
            {
                accessor: 'leader_name',
                title: t('volunteerTeams.leader'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.leader_name || '—',
            },
            {
                accessor: 'members_count',
                title: t('volunteerTeams.membersCount'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.members_count ?? 0,
            },
            {
                accessor: 'description',
                title: t('volunteerTeams.description'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.description || '—',
            },
            {
                accessor: 'is_active',
                title: t('volunteerTeams.isActive'),
                sortable: true,
                toggleable: true,
                render: (record) => (
                    <StatusBadge
                        status={record.is_active ? 'active' : 'inactive'}
                        labels={{
                            active: t('volunteerTeams.active'),
                            inactive: t('volunteerTeams.inactive'),
                        }}
                    />
                ),
            },
            {
                accessor: 'is_registration_open',
                title: t('volunteerTeams.registrationStatus'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => (
                    <StatusBadge
                        status={record.is_currently_open ? 'active' : 'inactive'}
                        labels={{
                            active: t('volunteerTeams.registrationOpen'),
                            inactive: t('volunteerTeams.registrationClosed'),
                        }}
                    />
                ),
            },
            {
                accessor: 'created_by',
                title: t('volunteerTeams.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.created_by || '—',
            },
            {
                accessor: 'updated_by',
                title: t('volunteerTeams.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.updated_by || '—',
            },
            {
                accessor: 'created_at',
                title: t('table.createdAt'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.created_at || '—',
            },
            {
                accessor: 'updated_at',
                title: t('table.updatedAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.updated_at || '—',
            },
            {
                accessor: 'actions',
                title: t('table.actions'),
                width: 110,
                textAlign: 'center',
                toggleable: false,
                render: (record) => (
                    <AppGroup gap="xs" justify="center" wrap="nowrap">
                        <AppTooltip label={t('actions.view')}>
                            <AppActionIcon
                                variant="light"
                                color="blue"
                                aria-label={t('actions.view')}
                                onClick={() => router.visit(record.urls.show)}
                            >
                                <Icon name="eye" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                        <AppTooltip label={t('actions.delete')}>
                            <AppActionIcon
                                variant="light"
                                color="red"
                                aria-label={t('actions.delete')}
                                onClick={() => router.visit(record.urls.delete)}
                            >
                                <Icon name="trash" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                    </AppGroup>
                ),
            },
        ],
        [t],
    );
}
