import { Badge, Group, ActionIcon, Tooltip } from '@mantine/core';
import { router } from '@inertiajs/react';

import type { EventCategory, EventCategoryLabels } from '@/features/admin/temple-event-category/types';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';

export default function createEventCategoryColumns(
    labels: EventCategoryLabels,
): DataTableColumn<EventCategory>[] {
    return [
        {
            accessor: 'index',
            title: labels.index,
            sortable: true,
            toggleable: false,
            render: (_category, index) => index + 1,
        },
        {
            accessor: 'event_category_name',
            title: labels.name,
            sortable: true,
            toggleable: false,
            render: (category) => category.event_category_name,
        },
    ];
}

export function createEventCategoryAdditionalColumns(
    labels: EventCategoryLabels,
): DataTableColumn<EventCategory>[] {
    return [
        {
            accessor: 'slug',
            title: labels.slug,
            sortable: true,
            toggleable: true,
            render: (category) => category.slug || '—',
        },
        {
            accessor: 'display_order',
            title: labels.display_order,
            textAlign: 'center',
            sortable: true,
            toggleable: true,
        },
        {
            accessor: 'is_active',
            title: labels.status,
            sortable: true,
            toggleable: true,
            render: (category) => (
                <Badge color={category.is_active ? 'green' : 'gray'} variant="light">
                    {category.is_active ? labels.status_active : labels.status_hidden}
                </Badge>
            ),
        },
        {
            accessor: 'created_at',
            title: labels.created_at,
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (category) => category.created_at_formatted,
        },
        {
            accessor: 'updated_at',
            title: labels.updated_at,
            sortable: true,
            toggleable: true,
            render: (category) => category.updated_at_formatted,
        },
        {
            accessor: 'actions',
            title: labels.actions,
            textAlign: 'right',
            toggleable: false,
            render: (category) => (
                <Group justify="flex-end" gap="xs" wrap="nowrap">
                    <Tooltip label={labels.edit} position="top" withArrow>
                        <ActionIcon
                            variant="light"
                            title={labels.edit}
                            onClick={() => router.visit(category.detail_url)}
                            aria-label={`${labels.edit}: ${category.event_category_name}`}
                        >
                            <Icon name="pencil" size={17} />
                        </ActionIcon>
                    </Tooltip>

                    <Tooltip label={labels.delete} position="top" withArrow>
                        <ActionIcon
                            variant="light"
                            title={labels.delete}
                            onClick={() => router.visit(category.delete_confirmation_url)}
                            color="red"
                            aria-label={`${labels.edit}: ${category.event_category_name}`}
                        >
                            <Icon name="trash" size={17} />
                        </ActionIcon>
                    </Tooltip>
                </Group>
            ),
        },
    ];
}
