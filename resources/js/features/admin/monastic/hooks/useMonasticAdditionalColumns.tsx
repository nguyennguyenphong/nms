import { router } from '@inertiajs/react';
import { Group } from '@mantine/core';
import { useMemo } from 'react';

import type { MonasticItem } from '@/features/admin/monastic/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

export function useMonasticAdditionalColumns(): DataTableColumn<MonasticItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'rank_title',
                title: t('monastic.table.rankTitle'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (row) => row.rank_title || '—',
            },
            {
                accessor: 'role_at_temple',
                title: t('monastic.table.roleAtTemple'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (row) => row.role_at_temple || '—',
            },
            {
                accessor: 'display_order',
                title: t('monastic.table.displayOrder'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 100,
                textAlign: 'center',
            },
            {
                accessor: 'han_nom_name',
                title: t('monastic.hanNomName'),
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.han_nom_name || '—',
            },
            {
                accessor: 'lineage_sect',
                title: t('monastic.lineageSect'),
                toggleable: true,
                defaultToggle: false,
                width: 160,
                render: (row) => row.lineage_sect || '—',
            },
            {
                accessor: 'teacher_name',
                title: t('monastic.teacherName'),
                toggleable: true,
                defaultToggle: false,
                width: 180,
                render: (row) => row.teacher_name || '—',
            },
            {
                accessor: 'education_level',
                title: t('monastic.educationLevel'),
                toggleable: true,
                defaultToggle: false,
                width: 180,
                render: (row) => row.education_level || '—',
            },
            {
                accessor: 'ordination_date',
                title: t('monastic.ordinationDate'),
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.ordination_date || '—',
            },
            {
                accessor: 'precept_date',
                title: t('monastic.preceptDate'),
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.precept_date || '—',
            },
            {
                accessor: 'is_deceased',
                title: t('monastic.isDeceased'),
                toggleable: true,
                defaultToggle: false,
                width: 130,
                render: (row) => (
                    <StatusBadge
                        status={row.is_deceased ? 'inactive' : 'active'}
                        labels={{
                            active: t('monastic.statuses.active'),
                            inactive: t('monastic.statuses.deceased'),
                        }}
                    />
                ),
            },
            {
                accessor: 'date_of_death',
                title: t('monastic.dateOfDeath'),
                toggleable: true,
                defaultToggle: false,
                width: 120,
                render: (row) => row.date_of_death ?? '—',
            },
            {
                accessor: 'created_at',
                title: t('monastic.table.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 165,
                render: (row) => row.created_at || '—',
            },
            {
                accessor: 'created_name',
                title: t('monastic.table.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.created_name || '—',
            },
            {
                accessor: 'updated_at',
                title: t('monastic.table.updatedAt'),
                sortable: true,
                toggleable: true,
                width: 165,
                render: (row) => row.updated_at || '—',
            },
            {
                accessor: 'updated_name',
                title: t('monastic.table.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.updated_name || '—',
            },
            {
                accessor: 'actions',
                title: t('monastic.table.actions'),
                width: 100,
                textAlign: 'right',
                toggleable: false,
                render: (row) => (
                    <Group gap="xs" justify="flex-end" wrap="nowrap">
                        <AppTooltip label={t('actions.edit')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                color="blue"
                                onClick={() => router.visit(row.detail_url)}
                                aria-label={t('actions.edit')}
                            >
                                <Icon name="eye" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                        <AppTooltip label={t('actions.delete')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                color="red"
                                onClick={() => router.visit(row.delete_confirmation_url)}
                                aria-label={t('actions.delete')}
                            >
                                <Icon name="trash" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                    </Group>
                ),
            },
        ],
        [t],
    );
}
