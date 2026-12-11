import { Badge, Group } from '@mantine/core';
import { useMemo } from 'react';

import type { GalleryCategory } from '@/features/admin/temple-gallery-category/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

interface UseGalleryCategoryAdditionalColumnsProps {
    onEdit: (category: GalleryCategory) => void;
    onDelete: (category: GalleryCategory) => void;
}

export default function useGalleryCategoryAdditionalColumns({
    onEdit,
    onDelete,
}: UseGalleryCategoryAdditionalColumnsProps): DataTableColumn<GalleryCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'parent_id',
                title: t('templeGalleryCategory.parentCategory'),
                sortable: true,
                toggleable: true,
                render: (category) =>
                    category.parent_name || t('templeGalleryCategory.rootCategory'),
            },
            {
                accessor: 'slug',
                title: t('templeGalleryCategory.slug'),
                sortable: true,
                toggleable: true,
                render: (category) => category.slug || '—',
            },
            {
                accessor: 'depth_level',
                title: t('templeGalleryCategory.depthLevel'),
                textAlign: 'center',
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (category) => (
                    <Badge size="xs" variant="light" color="gray">
                        {category.depth_level}
                    </Badge>
                ),
            },
            {
                accessor: 'display_order',
                title: t('templeGalleryCategory.displayOrder'),
                textAlign: 'center',
                sortable: true,
                toggleable: true,
            },
            {
                accessor: 'is_active',
                title: t('templeGalleryCategory.active'),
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
                title: t('templeGalleryCategory.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (category) => category.created_at || '—',
            },
            {
                accessor: 'creator_name',
                title: t('templeGalleryCategory.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (category) => category.creator_name || '—',
            },
            {
                accessor: 'updated_at',
                title: t('templeGalleryCategory.updatedAt'),
                sortable: true,
                toggleable: true,
                render: (category) => category.updated_at || '—',
            },
            {
                accessor: 'updater_name',
                title: t('templeGalleryCategory.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (category) => category.updater_name || '—',
            },
            {
                accessor: 'actions',
                title: t('templeGalleryCategory.actions'),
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
                                aria-label={`${t('actions.edit')}: ${category.gallery_category_name}`}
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
                                aria-label={`${t('actions.delete')}: ${category.gallery_category_name}`}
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
