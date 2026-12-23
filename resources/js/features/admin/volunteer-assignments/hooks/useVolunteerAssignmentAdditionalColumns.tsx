import { router } from '@inertiajs/react';
import { useMemo } from 'react';

import type { VolunteerAssignmentItem } from '@/features/admin/volunteer-assignments/types';
import { useTranslation } from '@/shared/i18n';
import { AppGroup, StatusBadge } from '@/shared/ui';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

export function useVolunteerAssignmentAdditionalColumns(): DataTableColumn<VolunteerAssignmentItem>[] {
    const { t } = useTranslation();

    return useMemo<DataTableColumn<VolunteerAssignmentItem>[]>(
        () => [
            {
                accessor: 'slug',
                title: t('volunteerAssignments.slug'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.slug || '—',
            },
            {
                accessor: 'dharma_name',
                title: t('volunteerAssignments.dharmaName'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.dharma_name || '—',
            },
            {
                accessor: 'event_title',
                title: t('volunteerAssignments.event'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.event_title || '—',
            },
            {
                accessor: 'shift_start',
                title: t('volunteerAssignments.shiftStart'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.shift_start || '—',
            },
            {
                accessor: 'shift_end',
                title: t('volunteerAssignments.shiftEnd'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.shift_end || '—',
            },
            {
                accessor: 'status',
                title: t('volunteerAssignments.status'),
                sortable: true,
                toggleable: true,
                render: (record) => (
                    <StatusBadge
                        status={record.status}
                        labels={{
                            assigned: t('volunteerAssignments.statuses.assigned'),
                            in_progress: t(
                                'volunteerAssignments.statuses.in_progress',
                            ),
                            completed: t(
                                'volunteerAssignments.statuses.completed',
                            ),
                            cancelled: t(
                                'volunteerAssignments.statuses.cancelled',
                            ),
                        }}
                    />
                ),
            },
            {
                accessor: 'created_by',
                title: t('volunteerAssignments.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (record) => record.created_by || '—',
            },
            {
                accessor: 'updated_by',
                title: t('volunteerAssignments.updatedBy'),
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
