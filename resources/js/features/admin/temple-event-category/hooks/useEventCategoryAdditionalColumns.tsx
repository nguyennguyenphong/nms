import { Group } from '@mantine/core';
import { useMemo } from 'react';

import type { EventCategory } from '@/features/admin/temple-event-category/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

interface UseEventCategoryAdditionalColumnsProps {
    onEdit: (category: EventCategory) => void;
    onDelete: (category: EventCategory) => void;
}

export default function useEventCategoryAdditionalColumns({
    onEdit,
    onDelete,
}: UseEventCategoryAdditionalColumnsProps): DataTableColumn<EventCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'slug',
                title: t('templeEventCategory.slug'),
                sortable: true,
                toggleable: true,
                render: (category) => category.slug || '—',
            },
            {
                accessor: 'display_order',
                title: t('templeEventCategory.displayOrder'),
                textAlign: 'center',
                sortable: true,
                toggleable: true,
            },
            {
                accessor: 'is_active',
                title: t('templeEventCategory.active'),
                sortable: true,
                toggleable: true,
                render: (category) => (
                    <StatusBadge
                        status={category.is_active ? 'active' : 'inactive'}
                        labels={{
                            active: t('stats.active'),
                            inactive: t('stats.hidden'),
                        }}
                    />
                ),
            },
            {
                accessor: 'created_at',
                title: t('templeEventCategory.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (category) => category.created_at || '—',
            },
            {
                accessor: 'creator_name',
                title: t('templeEventCategory.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (category) => category.creator_name || '—',
            },
            {
                accessor: 'updated_at',
                title: t('templeEventCategory.updatedAt'),
                sortable: true,
                toggleable: true,
                render: (category) => category.updated_at || '—',
            },
            {
                accessor: 'updater_name',
                title: t('templeEventCategory.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (category) => category.updater_name || '—',
            },
            {
                accessor: 'actions',
                title: t('templeEventCategory.actions'),
                textAlign: 'right',
                toggleable: false,
                render: (category) => (
                    <Group justify="flex-end" gap="xs" wrap="nowrap">
                        <AppTooltip
                            label={t('overlay.tooltip.edit')}
                            position="top"
                            withArrow
                        >
                            <AppActionIcon
                                variant="light"
                                title={t('actions.edit')}
                                onClick={() => onEdit(category)}
                                aria-label={`${t('actions.edit')}: ${category.event_category_name}`}
                            >
                                <Icon name="pencil" size={17} />
                            </AppActionIcon>
                        </AppTooltip>

                        <AppTooltip
                            label={t('overlay.tooltip.delete')}
                            position="top"
                            withArrow
                        >
                            <AppActionIcon
                                variant="light"
                                title={t('actions.delete')}
                                onClick={() => onDelete(category)}
                                color="red"
                                aria-label={`${t('actions.delete')}: ${category.event_category_name}`}
                            >
                                <Icon name="trash" size={17} />
                            </AppActionIcon>
                        </AppTooltip>
                    </Group>
                ),
            },
        ],
        [t, onEdit, onDelete],
    );
}
