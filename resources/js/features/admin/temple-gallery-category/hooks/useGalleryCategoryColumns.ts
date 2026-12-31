import { useMemo } from 'react';

import type { GalleryCategory } from '@/features/admin/temple-gallery-category/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export default function useGalleryCategoryColumns(): DataTableColumn<GalleryCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'gallery_category_name',
                title: t('templeGalleryCategory.templeGalleryCategoryName'),
                sortable: true,
                toggleable: false,
                render: (category) => category.gallery_category_name,
            },
        ],
        [t],
    );
}
