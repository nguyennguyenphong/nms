import { Group } from '@mantine/core';
import { router } from '@inertiajs/react';

import type { EventCategory } from '@/features/admin/temple-event-category/types';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { useTranslation } from "@/shared/i18n";

export default function createEventCategoryColumns(): DataTableColumn<EventCategory>[] {
    const { t } = useTranslation();
    return [
        {
            accessor: 'index',
            title: t("templeEventCategory.index"),
            sortable: true,
            toggleable: false,
            render: (_category, index) => index + 1,
        },
        {
            accessor: 'event_category_name',
            title: t("templeEventCategory.templeEventCategoryName"),
            sortable: true,
            toggleable: false,
            render: (category) => category.event_category_name,
        },
    ];
}

export function createEventCategoryAdditionalColumns(): DataTableColumn<EventCategory>[] {
    const { t } = useTranslation();
    return [
        {
            accessor: 'slug',
            title: t("templeEventCategory.slug"),
            sortable: true,
            toggleable: true,
            render: (category) => category.slug || '—',
        },
        {
            accessor: 'display_order',
            title: t("templeEventCategory.displayOrder"),
            textAlign: 'center',
            sortable: true,
            toggleable: true,
        },
        {
            accessor: 'is_active',
            title: t("templeEventCategory.active"),
            sortable: true,
            toggleable: true,
            render: (category) => (
                <StatusBadge
                    status={category.is_active ? 'active' : 'inactive'}
                    labels={{
                        active: t("templeEventCategory.statusActive"),
                        inactive: t("templeEventCategory.statusHidden"),
                    }}
                />
            ),
        },
        {
            accessor: 'created_at',
            title: t("templeEventCategory.createdAt"),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (category) => category.created_at_formatted,
        },
        {
            accessor: 'created_name',
            title: t("templeEventCategory.createdBy"),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (category) => category.created_name || '—',
        },
        {
            accessor: 'updated_at',
            title: t("templeEventCategory.updatedAt"),
            sortable: true,
            toggleable: true,
            render: (category) => category.updated_at_formatted,
        },
        {
            accessor: 'updated_name',
            title: t("templeEventCategory.updatedBy"),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (category) => category.updated_name || '—',
        },
        {
            accessor: 'actions',
            title: t("templeEventCategory.actions"),
            textAlign: 'right',
            toggleable: false,
            render: (category) => (
                <Group justify="flex-end" gap="xs" wrap="nowrap">
                    <AppTooltip label={t("overlay.tooltip.edit")} position="top" withArrow>
                        <AppActionIcon
                            variant="light"
                            title={t("actions.edit")}
                            onClick={() => router.visit(category.detail_url)}
                            aria-label={`${t("actions.edit")}: ${category.event_category_name}`}
                        >
                            <Icon name="pencil" size={17} />
                        </AppActionIcon>
                    </AppTooltip>

                    <AppTooltip label={t("overlay.tooltip.delete")} position="top" withArrow>
                        <AppActionIcon
                            variant="light"
                            title={t("actions.delete")}
                            onClick={() => router.visit(category.delete_confirmation_url)}
                            color="red"
                            aria-label={`${t("actions.delete")}: ${category.event_category_name}`}
                        >
                            <Icon name="trash" size={17} />
                        </AppActionIcon>
                    </AppTooltip>
                </Group>
            ),
        },
    ];
}
