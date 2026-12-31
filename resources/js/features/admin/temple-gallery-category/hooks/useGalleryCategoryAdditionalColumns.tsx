import { Badge } from '@mantine/core';
import { useMemo } from 'react';

import type { GalleryCategory } from '@/features/admin/temple-gallery-category/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';

export default function useGalleryCategoryAdditionalColumns(): DataTableColumn<GalleryCategory>[] {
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
                accessor: 'creator_name',
                title: t('templeGalleryCategory.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (category) => category.creator_name || '—',
            },
            {
                accessor: 'updater_name',
                title: t('templeGalleryCategory.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (category) => category.updater_name || '—',
            },
        ],
        [t],
    );
}
