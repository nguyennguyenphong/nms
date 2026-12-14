import { Anchor, Badge, Group } from '@mantine/core';
import { Link, router } from '@inertiajs/react';

import type { TempleEvent } from '@/features/admin/temple-event/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

export default function useEventAdditionalColumns(): DataTableColumn<TempleEvent>[] {
    const { t } = useTranslation();

    const renderBooleanBadge = (flag: boolean | undefined) => (
        <Badge variant="light" size="sm" color={flag ? 'teal' : 'gray'}>
            {flag ? t('stats.yes') : t('stats.no')}
        </Badge>
    );

    return [
        {
            accessor: 'category_name',
            title: t("templeEvent.eventCategory"),
            sortable: false,
            toggleable: true,
            render: (event) =>
                event.category_name && event.category_url ? (
                    <Anchor
                        component={Link}
                        href={event.category_url}
                        size="sm"
                        fw={500}
                        onClick={(e) => e.stopPropagation()}
                    >
                        {event.category_name}
                    </Anchor>
                ) : (
                    event.category_name || '—'
                ),
        },
        {
            accessor: 'tags',
            title: t('templeEvent.tags'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => {
                const tags = event.tags ?? [];
                if (tags.length === 0) {
                    return '—';
                }

                return (
                    <Group gap={4} wrap="wrap">
                        {tags.map((tag) => (
                            <Badge key={tag.id} size="xs" variant="light" color="gray">
                                {tag.name}
                            </Badge>
                        ))}
                    </Group>
                );
            },
        },
        {
            accessor: 'slug',
            title: t('templeEvent.slug'),
            sortable: true,
            toggleable: true,
            render: (event) => event.slug || '—',
        },
        {
            accessor: 'description',
            title: t('templeEvent.description'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => event.description || '—',
        },
        {
            accessor: 'event_type',
            title: t('templeEvent.eventType'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (event) => {
                if (!event.event_type) {
                    return '—';
                }

                const key = `templeEvent.eventTypes.${event.event_type}`;
                const translated = t(key);

                return translated !== key ? translated : event.event_type;
            },
        },
        {
            accessor: 'location',
            title: t('templeEvent.location'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => event.location || '—',
        },
        {
            accessor: 'map_latitude',
            title: t('templeEvent.mapLatitude'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => event.map_latitude ?? '—',
        },
        {
            accessor: 'map_longitude',
            title: t('templeEvent.mapLongitude'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => event.map_longitude ?? '—',
        },
        {
            accessor: 'start_date',
            title: t('templeEvent.startDate'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => event.start_date_formatted || event.start_date || '—',
        },
        {
            accessor: 'end_date',
            title: t('templeEvent.endDate'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => event.end_date_formatted || event.end_date || '—',
        },
        {
            accessor: 'requires_approval',
            title: t('templeEvent.requiresApproval'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => renderBooleanBadge(event.requires_approval),
        },
        {
            accessor: 'requires_registration',
            title: t('templeEvent.requiresRegistration'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => renderBooleanBadge(event.requires_registration),
        },
        {
            accessor: 'current_participants',
            title: t('templeEvent.currentParticipants'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => event.current_participants ?? '—',
        },
        {
            accessor: 'max_participants',
            title: t('templeEvent.maxParticipants'),
            sortable: false,
            toggleable: true,
            render: (event) => event.max_participants ?? '—',
        },
        {
            accessor: 'is_public',
            title: t('templeEvent.isPublic'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => renderBooleanBadge(event.is_public),
        },
        {
            accessor: 'is_featured',
            title: t('templeEvent.isFeatured'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => renderBooleanBadge(event.is_featured),
        },
        {
            accessor: 'is_breaking',
            title: t('templeEvent.isBreaking'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => renderBooleanBadge(event.is_breaking),
        },
        {
            accessor: 'is_repeated',
            title: t('templeEvent.isRepeated'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => renderBooleanBadge(event.is_repeated),
        },
        {
            accessor: 'allow_comment',
            title: t('templeEvent.allowComment'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => renderBooleanBadge(event.allow_comment),
        },
        {
            accessor: 'allow_share',
            title: t('templeEvent.allowShare'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => renderBooleanBadge(event.allow_share),
        },
        {
            accessor: 'allow_download',
            title: t('templeEvent.allowDownload'),
            sortable: false,
            toggleable: true,
            render: (event) => renderBooleanBadge(event.allow_download),
        },
        {
            accessor: 'allow_print',
            title: t('templeEvent.allowPrint'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => renderBooleanBadge(event.allow_print),
        },
        {
            accessor: 'status',
            title: t('templeEvent.status'),
            sortable: true,
            toggleable: true,
            render: (event) => (
                <StatusBadge
                    status={event.status}
                    labels={{
                        draft: t('stats.draft'),
                        pending: t('stats.pending'),
                        scheduled: t('stats.scheduled'),
                        published: t('stats.published'),
                        rejected: t('stats.rejected'),
                        archived: t('stats.archived'),
                    }}
                />
            ),
        },
        {
            accessor: 'created_at',
            title: t('templeEvent.createdAt'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (event) => event.created_at_formatted,
        },
        {
            accessor: 'created_name',
            title: t('templeEvent.createdBy'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => event.created_name || '—',
        },
        {
            accessor: 'updated_at',
            title: t('templeEvent.updatedAt'),
            sortable: true,
            toggleable: true,
            render: (event) => event.updated_at_formatted,
        },
        {
            accessor: 'updated_name',
            title: t('templeEvent.updatedBy'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => event.updated_name || '—',
        },
        {
            accessor: 'actions',
            title: t('templeEvent.actions'),
            textAlign: 'right',
            toggleable: false,
            render: (event) => (
                <Group justify="flex-end" gap="xs" wrap="nowrap">
                    <AppTooltip label={t('overlay.tooltip.edit')} position="top" withArrow>
                        <AppActionIcon
                            variant="light"
                            title={t('actions.edit')}
                            onClick={() => router.visit(event.detail_url)}
                            aria-label={` ${t('actions.edit')}: ${event.title}`}
                        >
                            <Icon name="pencil" size={17} />
                        </AppActionIcon>
                    </AppTooltip>

                    <AppTooltip label={t('overlay.tooltip.delete')} position="top" withArrow>
                        <AppActionIcon
                            variant="light"
                            color="red"
                            title={t('actions.delete')}
                            onClick={() => router.visit(event.delete_confirmation_url)}
                            aria-label={` ${t('actions.delete')}: ${event.title}`}
                        >
                            <Icon name="trash" size={17} />
                        </AppActionIcon>
                    </AppTooltip>
                </Group>
            ),
        },
    ];
}
