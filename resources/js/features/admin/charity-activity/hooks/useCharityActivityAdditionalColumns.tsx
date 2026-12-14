import { Link, router } from '@inertiajs/react';
import { Anchor, Badge, Group } from '@mantine/core';

import type { CharityActivity } from '@/features/admin/charity-activity/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

export default function useCharityActivityAdditionalColumns(): DataTableColumn<CharityActivity>[] {
    const { t } = useTranslation();

    const renderBooleanBadge = (value: boolean) => (
        <StatusBadge
            status={value ? 'active' : 'inactive'}
            labels={{
                active: t('actions.yes'),
                inactive: t('actions.no'),
            }}
        />
    );

    return [
        {
            accessor: 'fund_name',
            title: t('charityActivity.fund'),
            sortable: false,
            toggleable: true,
            render: (activity) =>
                activity.fund_name && activity.fund_url ? (
                    <Anchor
                        component={Link}
                        href={activity.fund_url}
                        size="sm"
                        fw={500}
                        onClick={(e) => e.stopPropagation()}
                    >
                        {activity.fund_name}
                    </Anchor>
                ) : (
                    activity.fund_name || '—'
                ),
        },
        {
            accessor: 'tags',
            title: t('charityActivity.tags'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => {
                const tags = activity.tags ?? [];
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
            title: t('charityActivity.slug'),
            sortable: true,
            toggleable: true,
            render: (activity) => activity.slug || '—',
        },
        {
            accessor: 'description',
            title: t('charityActivity.description'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => activity.description || '—',
        },
        {
            accessor: 'type',
            title: t('charityActivity.type'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => {
                if (!activity.type) {
                    return '—';
                }

                const key = `charityActivity.types.${activity.type}` as const;
                const translated = t(key as Parameters<typeof t>[0]);
                return translated !== key ? translated : activity.type_label || activity.type;
            },
        },
        {
            accessor: 'address',
            title: t('charityActivity.address'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => activity.address || '—',
        },
        {
            accessor: 'start_date',
            title: t('charityActivity.startDate'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => activity.start_date_formatted || '—',
        },
        {
            accessor: 'end_date',
            title: t('charityActivity.endDate'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => activity.end_date_formatted || '—',
        },
        {
            accessor: 'target_amount',
            title: t('charityActivity.targetAmount'),
            sortable: true,
            toggleable: true,
            render: (activity) => activity.target_amount_formatted,
        },
        {
            accessor: 'raised_amount',
            title: t('charityActivity.raisedAmount'),
            sortable: true,
            toggleable: true,
            render: (activity) => activity.raised_amount_formatted,
        },
        {
            accessor: 'is_public',
            title: t('templeEvent.isPublic'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => renderBooleanBadge(activity.is_public),
        },
        {
            accessor: 'is_featured',
            title: t('templeEvent.isFeatured'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => renderBooleanBadge(activity.is_featured),
        },
        {
            accessor: 'is_breaking',
            title: t('templeEvent.isBreaking'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => renderBooleanBadge(activity.is_breaking),
        },
        {
            accessor: 'is_repeated',
            title: t('templeEvent.isRepeated'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => renderBooleanBadge(activity.is_repeated),
        },
        {
            accessor: 'allow_comment',
            title: t('templeEvent.allowComment'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => renderBooleanBadge(activity.allow_comment),
        },
        {
            accessor: 'allow_share',
            title: t('templeEvent.allowShare'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => renderBooleanBadge(activity.allow_share),
        },
        {
            accessor: 'allow_download',
            title: t('templeEvent.allowDownload'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => renderBooleanBadge(activity.allow_download),
        },
        {
            accessor: 'allow_print',
            title: t('templeEvent.allowPrint'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => renderBooleanBadge(activity.allow_print),
        },
        {
            accessor: 'status',
            title: t('charityActivity.status'),
            sortable: true,
            toggleable: true,
            render: (activity) => (
                <StatusBadge
                    status={activity.status}
                    labels={{
                        planned: t('charityActivity.statuses.planned'),
                        ongoing: t('charityActivity.statuses.ongoing'),
                        completed: t('charityActivity.statuses.completed'),
                        cancelled: t('charityActivity.statuses.cancelled'),
                    }}
                />
            ),
        },
        {
            accessor: 'created_at',
            title: t('charityActivity.createdAt'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => activity.created_at_formatted,
        },
        {
            accessor: 'created_name',
            title: t('charityActivity.createdBy'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => activity.created_name || '—',
        },
        {
            accessor: 'updated_at',
            title: t('charityActivity.updatedAt'),
            sortable: true,
            toggleable: true,
            render: (activity) => activity.updated_at_formatted,
        },
        {
            accessor: 'updated_name',
            title: t('charityActivity.updatedBy'),
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (activity) => activity.updated_name || '—',
        },
        {
            accessor: 'actions',
            title: t('charityActivity.actions'),
            textAlign: 'right',
            toggleable: false,
            render: (activity) => (
                <Group justify="flex-end" gap="xs" wrap="nowrap">
                    <AppTooltip label={t('overlay.tooltip.edit')} position="top" withArrow>
                        <AppActionIcon
                            variant="light"
                            title={t('actions.edit')}
                            onClick={() => router.visit(activity.detail_url)}
                            aria-label={`${t('actions.edit')}: ${activity.title}`}
                        >
                            <Icon name="pencil" size={17} />
                        </AppActionIcon>
                    </AppTooltip>

                    <AppTooltip label={t('overlay.tooltip.delete')} position="top" withArrow>
                        <AppActionIcon
                            variant="light"
                            color="red"
                            title={t('actions.delete')}
                            onClick={() => router.visit(activity.delete_confirmation_url)}
                            aria-label={`${t('actions.delete')}: ${activity.title}`}
                        >
                            <Icon name="trash" size={17} />
                        </AppActionIcon>
                    </AppTooltip>
                </Group>
            ),
        },
    ];
}
