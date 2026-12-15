import { router } from '@inertiajs/react';
import { Group } from '@mantine/core';
import { useMemo } from 'react';

import type { BuddhistItem } from '@/features/admin/buddhist/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

export function useBuddhistAdditionalColumns(): DataTableColumn<BuddhistItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'dharma_name',
                title: t('buddhist.table.dharmaName'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (row) => row.dharma_name || '—',
            },
            {
                accessor: 'gender',
                title: t('buddhist.table.gender'),
                toggleable: true,
                defaultToggle: false,
                width: 100,
                render: (row) => {
                    if (row.gender === 'male') {
                        return t('buddhist.genders.male');
                    }
                    if (row.gender === 'female') {
                        return t('buddhist.genders.female');
                    }
                    if (row.gender === 'other') {
                        return t('buddhist.genders.other');
                    }
                    return '—';
                },
            },
            {
                accessor: 'date_of_birth',
                title: t('buddhist.table.dateOfBirth'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 120,
                render: (row) => row.date_of_birth || '—',
            },
            {
                accessor: 'has_taken_refuge',
                title: t('buddhist.table.hasTakenRefuge'),
                toggleable: true,
                defaultToggle: false,
                width: 130,
                render: (row) => (
                    <StatusBadge
                        status={row.has_taken_refuge ? 'active' : 'inactive'}
                        labels={{
                            active: t('buddhist.refugeStatuses.taken'),
                            inactive: t('buddhist.refugeStatuses.notTaken'),
                        }}
                    />
                ),
            },
            {
                accessor: 'refuge_date',
                title: t('buddhist.table.refugeDate'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 120,
                render: (row) => row.refuge_date || '—',
            },
            {
                accessor: 'refuge_master',
                title: t('buddhist.table.refugeMaster'),
                toggleable: true,
                defaultToggle: false,
                width: 160,
                render: (row) => row.refuge_master || '—',
            },
            {
                accessor: 'refuge_certificate_number',
                title: t('buddhist.table.refugeCertificateNumber'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (row) => row.refuge_certificate_number || '—',
            },
            {
                accessor: 'address',
                title: t('buddhist.table.address'),
                toggleable: true,
                defaultToggle: false,
                width: 200,
                render: (row) => row.address || '—',
            },
            {
                accessor: 'city',
                title: t('buddhist.table.city'),
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.city || '—',
            },
            {
                accessor: 'ward',
                title: t('buddhist.table.ward'),
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.ward || '—',
            },
            {
                accessor: 'occupation',
                title: t('buddhist.table.occupation'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (row) => row.occupation || '—',
            },
            {
                accessor: 'education_level',
                title: t('buddhist.table.educationLevel'),
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.education_level || '—',
            },
            {
                accessor: 'member_status',
                title: t('buddhist.table.memberStatus'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 130,
                render: (row) => (
                    <StatusBadge
                        status={row.member_status ? 'active' : 'inactive'}
                        labels={{
                            active: t('buddhist.statuses.active'),
                            inactive: t('buddhist.statuses.inactive'),
                        }}
                    />
                ),
            },
            {
                accessor: 'created_at',
                title: t('buddhist.table.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 165,
                render: (row) => row.created_at || '—',
            },
            {
                accessor: 'created_name',
                title: t('buddhist.table.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.created_name || '—',
            },
            {
                accessor: 'updated_at',
                title: t('buddhist.table.updatedAt'),
                sortable: true,
                toggleable: true,
                width: 165,
                render: (row) => row.updated_at || '—',
            },
            {
                accessor: 'updated_name',
                title: t('buddhist.table.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                width: 140,
                render: (row) => row.updated_name || '—',
            },
            {
                accessor: 'actions',
                title: t('buddhist.table.actions'),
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
