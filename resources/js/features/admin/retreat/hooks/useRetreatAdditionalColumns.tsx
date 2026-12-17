import { Link } from '@inertiajs/react';
import { Anchor, Group } from '@mantine/core';
import { useMemo } from 'react';

import type { Retreat } from '@/features/admin/retreat/types';
import { useTranslation } from '@/shared/i18n';
import { useSystemFormat } from '@/shared/utils/systemFormat';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

interface UseRetreatAdditionalColumnsProps {
    locale: string;
    onEdit: (retreat: Retreat) => void;
    onDelete: (retreat: Retreat) => void;
}

export default function useRetreatAdditionalColumns({
    locale: _locale,
    onEdit,
    onDelete,
}: UseRetreatAdditionalColumnsProps): DataTableColumn<Retreat>[] {
    const { t } = useTranslation();
    const { formatCurrency, numberFormat } = useSystemFormat();

    return useMemo(
        () => [
            {
                accessor: 'category_name',
                title: t('retreat.retreatCategory'),
                sortable: false,
                toggleable: true,
                render: (retreat) =>
                    retreat.category_name && retreat.category_url ? (
                        <Anchor
                            component={Link}
                            href={retreat.category_url}
                            size="sm"
                            fw={500}
                            onClick={(e) => e.stopPropagation()}
                        >
                            {retreat.category_name}
                        </Anchor>
                    ) : (
                        retreat.category_name || '—'
                    ),
            },
            {
                accessor: 'slug',
                title: t('retreat.slug'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (retreat) => retreat.slug || '—',
            },
            {
                accessor: 'start_time',
                title: t('retreat.startTime'),
                sortable: true,
                toggleable: true,
                render: (retreat) => retreat.start_time_formatted || retreat.start_time || '—',
            },
            {
                accessor: 'end_time',
                title: t('retreat.endTime'),
                sortable: true,
                toggleable: true,
                render: (retreat) => retreat.end_time_formatted || retreat.end_time || '—',
            },
            {
                accessor: 'max_participants',
                title: t('retreat.maxParticipants'),
                textAlign: 'center',
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (retreat) =>
                    retreat.max_participants !== null
                        ? numberFormat.format(retreat.max_participants)
                        : t('retreat.unlimited'),
            },
            {
                accessor: 'fee_amount',
                title: t('retreat.feeAmount'),
                textAlign: 'right',
                sortable: true,
                toggleable: true,
                render: (retreat) =>
                    Number(retreat.fee_amount) > 0
                        ? formatCurrency(retreat.fee_amount)
                        : t('retreat.free'),
            },
            {
                accessor: 'status',
                title: t('retreat.status'),
                sortable: true,
                toggleable: true,
                render: (retreat) => (
                    <StatusBadge
                        status={retreat.status}
                        labels={{
                            [retreat.status]: retreat.status_label,
                        }}
                    />
                ),
            },
            {
                accessor: 'created_at',
                title: t('retreat.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (retreat) => retreat.created_at_formatted || '—',
            },
            {
                accessor: 'created_name',
                title: t('retreat.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (retreat) => retreat.created_name || '—',
            },
            {
                accessor: 'updated_at',
                title: t('retreat.updatedAt'),
                sortable: true,
                toggleable: true,
                render: (retreat) => retreat.updated_at_formatted || '—',
            },
            {
                accessor: 'updated_name',
                title: t('retreat.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (retreat) => retreat.updated_name || '—',
            },
            {
                accessor: 'actions',
                title: t('retreat.actions'),
                textAlign: 'right',
                toggleable: false,
                render: (retreat) => (
                    <Group justify="flex-end" gap="xs" wrap="nowrap">
                        <AppTooltip label={t('overlay.tooltip.edit')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                title={t('actions.edit')}
                                onClick={() => onEdit(retreat)}
                            >
                                <Icon name="pencil" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                        <AppTooltip label={t('overlay.tooltip.delete')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                color="red"
                                title={t('actions.delete')}
                                onClick={() => onDelete(retreat)}
                            >
                                <Icon name="trash" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                    </Group>
                ),
            },
        ],
        [formatCurrency, numberFormat, onDelete, onEdit, t],
    );
}
