import { Badge, Group } from '@mantine/core';
import { useMemo } from 'react';

import type { TempleGallery } from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

interface UseGalleryAdditionalColumnsProps {
    onEdit: (gallery: TempleGallery) => void;
    onDelete: (gallery: TempleGallery) => void;
}

export default function useGalleryAdditionalColumns({
    onEdit,
    onDelete,
}: UseGalleryAdditionalColumnsProps): DataTableColumn<TempleGallery>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'category_name',
                title: t('templeGallery.category'),
                sortable: false,
                toggleable: true,
                render: (gallery) => gallery.category_name || '—',
            },
            {
                accessor: 'slug',
                title: t('templeGallery.slug'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (gallery) => gallery.slug || '—',
            },
            {
                accessor: 'event_date',
                title: t('templeGallery.eventDate'),
                sortable: true,
                toggleable: true,
                render: (gallery) => gallery.event_date_formatted || '—',
            },
            {
                accessor: 'location',
                title: t('templeGallery.location'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (gallery) => gallery.location || '—',
            },
            {
                accessor: 'photographer',
                title: t('templeGallery.photographer'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (gallery) => gallery.photographer || '—',
            },
            {
                accessor: 'status',
                title: t('templeGallery.status'),
                sortable: true,
                toggleable: true,
                render: (gallery) => {
                    const color =
                        gallery.status === 'published'
                            ? 'green'
                            : gallery.status === 'archived'
                              ? 'gray'
                              : 'yellow';
                    const label =
                        gallery.status === 'published'
                            ? t('templeGallery.statusPublished')
                            : gallery.status === 'archived'
                              ? t('templeGallery.statusArchived')
                              : t('templeGallery.statusDraft');

                    return (
                        <Badge size="sm" variant="light" color={color}>
                            {label}
                        </Badge>
                    );
                },
            },
            {
                accessor: 'is_featured',
                title: t('templeGallery.isFeatured'),
                textAlign: 'center',
                sortable: false,
                toggleable: true,
                render: (gallery) => (
                    <Badge
                        size="sm"
                        variant="light"
                        color={gallery.is_featured ? 'blue' : 'gray'}
                    >
                        {gallery.is_featured
                            ? t('templeGallery.featuredYes')
                            : t('templeGallery.featuredNo')}
                    </Badge>
                ),
            },
            {
                accessor: 'display_order',
                title: t('templeGallery.displayOrder'),
                textAlign: 'center',
                sortable: true,
                toggleable: true,
            },
            {
                accessor: 'photos',
                title: t('templeGallery.photosCount'),
                textAlign: 'center',
                sortable: false,
                toggleable: true,
                render: (gallery) => gallery.photos.length,
            },
            {
                accessor: 'videos',
                title: t('templeGallery.videosCount'),
                textAlign: 'center',
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (gallery) => gallery.videos.length,
            },
            {
                accessor: 'view_count',
                title: t('templeGallery.viewCount'),
                textAlign: 'center',
                sortable: true,
                toggleable: true,
                defaultToggle: false,
            },
            {
                accessor: 'created_at',
                title: t('templeGallery.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (gallery) => gallery.created_at_formatted || '—',
            },
            {
                accessor: 'created_name',
                title: t('templeGallery.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (gallery) => gallery.created_name || '—',
            },
            {
                accessor: 'updated_at',
                title: t('templeGallery.updatedAt'),
                sortable: true,
                toggleable: true,
                render: (gallery) => gallery.updated_at_formatted || '—',
            },
            {
                accessor: 'updated_name',
                title: t('templeGallery.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (gallery) => gallery.updated_name || '—',
            },
            {
                accessor: 'actions',
                title: t('templeGallery.actions'),
                textAlign: 'right',
                toggleable: false,
                render: (gallery) => (
                    <Group justify="flex-end" gap="xs" wrap="nowrap">
                        <AppTooltip label={t('overlay.tooltip.edit')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                title={t('actions.edit')}
                                onClick={() => onEdit(gallery)}
                                aria-label={`${t('actions.edit')}: ${gallery.title}`}
                            >
                                <Icon name="pencil" size={17} />
                            </AppActionIcon>
                        </AppTooltip>
                        <AppTooltip label={t('overlay.tooltip.delete')} position="top" withArrow>
                            <AppActionIcon
                                variant="light"
                                title={t('actions.delete')}
                                onClick={() => onDelete(gallery)}
                                color="red"
                                aria-label={`${t('actions.delete')}: ${gallery.title}`}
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
