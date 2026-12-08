import { useMemo } from 'react';

import type { GalleryCategory } from '@/features/admin/temple-gallery-category/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseGalleryCategoryColumnsProps {
    rowOffset?: number;
}

export default function useGalleryCategoryColumns({
    rowOffset = 0,
}: UseGalleryCategoryColumnsProps = {}): DataTableColumn<GalleryCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('templeGalleryCategory.index'),
                sortable: false,
                toggleable: false,
                width: 72,
                render: (_category, index) => rowOffset + index + 1,
            },
            {
                accessor: 'gallery_category_name',
                title: t('templeGalleryCategory.templeGalleryCategoryName'),
                sortable: true,
                toggleable: false,
                render: (category) => category.gallery_category_name,
            },
        ],
        [t, rowOffset],
    );
}
