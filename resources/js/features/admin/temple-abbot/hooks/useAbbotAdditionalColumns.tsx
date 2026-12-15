import { router } from '@inertiajs/react';
import { Group } from '@mantine/core';
import { useMemo } from 'react';

import type { TempleAbbotItem } from '@/features/admin/temple-abbot/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

export function useAbbotAdditionalColumns(): DataTableColumn<TempleAbbotItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'tenure',
                title: t('templeAbbot.table.tenure'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (row) => row.tenure || '—',
            },
            {
                accessor: 'is_current',
                title: t('templeAbbot.table.isCurrent'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 120,
                render: (row) => (
                    <StatusBadge
                        status={row.is_current ? 'active' : 'inactive'}
                        labels={{
                            active: t('templeAbbot.statuses.current'),
                            inactive: t('templeAbbot.statuses.former'),
                        }}
                    />
                ),
            },
            {
                accessor: 'is_published',
                title: t('templeAbbot.table.isPublished'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 120,
                render: (row) => (
                    <StatusBadge
                        status={row.is_published ? 'published' : 'inactive'}
                        labels={{
                            published: t('templeAbbot.statuses.published'),
                            inactive: t('templeAbbot.statuses.hidden'),
                        }}
                    />
                ),
            },
            {
                accessor: 'han_nom_name',
                title: t('templeAbbot.hanNomName'),
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.han_nom_name || '—',
            },
            {
                accessor: 'date_of_birth',
                title: t('templeAbbot.dateOfBirth'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 110,
                render: (row) => row.date_of_birth ?? '—',
            },
            {
                accessor: 'ordination_year',
                title: t('templeAbbot.ordinationYear'),
                toggleable: true,
                defaultToggle: false,
                width: 120,
                render: (row) => row.ordination_year ?? '—',
            },
            {
                accessor: 'date_of_death',
                title: t('templeAbbot.dateOfDeath'),
                toggleable: true,
                defaultToggle: false,
                width: 120,
                render: (row) => row.date_of_death ?? '—',
            },
            {
                accessor: 'lineage_sect',
                title: t('templeAbbot.lineageSect'),
                toggleable: true,
                defaultToggle: false,
                width: 160,
                render: (row) => row.lineage_sect || '—',
            },
            {
                accessor: 'teacher_name',
                title: t('templeAbbot.teacherName'),
                toggleable: true,
                defaultToggle: false,
                width: 180,
                render: (row) => row.teacher_name || '—',
            },
            {
                accessor: 'home_town',
                title: t('templeAbbot.homeTown'),
                toggleable: true,
                defaultToggle: false,
                width: 160,
                render: (row) => row.home_town || '—',
            },
            {
                accessor: 'education',
                title: t('templeAbbot.education'),
                toggleable: true,
                defaultToggle: false,
                width: 180,
                render: (row) => row.education || '—',
            },
            {
                accessor: 'display_order',
                title: t('templeAbbot.table.displayOrder'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 100,
                textAlign: 'center',
            },
            {
                accessor: 'created_at',
                title: t('templeAbbot.table.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 165,
                render: (row) => row.created_at || '—',
            },
            {
                accessor: 'created_name',
                title: t('templeAbbot.table.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.created_name || '—',
            },
            {
                accessor: 'updated_at',
                title: t('templeAbbot.table.updatedAt'),
                sortable: true,
                toggleable: true,
                width: 165,
                render: (row) => row.updated_at || '—',
            },
            {
                accessor: 'updated_name',
                title: t('templeAbbot.table.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.updated_name || '—',
            },
            {
                accessor: 'actions',
                title: t('templeAbbot.table.actions'),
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
