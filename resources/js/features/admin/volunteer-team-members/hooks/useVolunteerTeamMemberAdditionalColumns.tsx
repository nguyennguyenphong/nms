import { router } from '@inertiajs/react';
import { useMemo } from 'react';

import type { VolunteerTeamMemberItem } from '@/features/admin/volunteer-team-members/types';
import { useTranslation } from '@/shared/i18n';
import { AppGroup, StatusBadge } from '@/shared/ui';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

export function useVolunteerTeamMemberAdditionalColumns(): DataTableColumn<VolunteerTeamMemberItem>[] {
    const { t } = useTranslation();

    return useMemo<DataTableColumn<VolunteerTeamMemberItem>[]>(
        () => [
            {
                accessor: 'dharma_name',
                title: t('volunteerTeamMembers.dharmaName'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.dharma_name || '—',
            },
            {
                accessor: 'joined_at',
                title: t('volunteerTeamMembers.joinedAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.joined_at || '—',
            },
            {
                accessor: 'left_at',
                title: t('volunteerTeamMembers.leftAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.left_at || '—',
            },
            {
                accessor: 'is_active',
                title: t('volunteerTeamMembers.isActive'),
                sortable: true,
                toggleable: true,
                render: (record) => (
                    <StatusBadge
                        status={record.is_active ? 'active' : 'inactive'}
                        labels={{
                            active: t('volunteerTeamMembers.active'),
                            inactive: t('volunteerTeamMembers.inactive'),
                        }}
                    />
                ),
            },
            {
                accessor: 'created_by',
                title: t('volunteerTeamMembers.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.created_by || '—',
            },
            {
                accessor: 'updated_by',
                title: t('volunteerTeamMembers.updatedBy'),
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
