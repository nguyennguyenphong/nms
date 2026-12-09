import { useMemo } from 'react';

import type { TempleGallery } from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseGalleryColumnsProps {
    rowOffset?: number;
}

export default function useGalleryColumns({
    rowOffset = 0,
}: UseGalleryColumnsProps = {}): DataTableColumn<TempleGallery>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('templeGallery.index'),
                sortable: false,
                toggleable: false,
                width: 72,
                render: (_gallery, index) => rowOffset + index + 1,
            },
            {
                accessor: 'title',
                title: t('templeGallery.title'),
                sortable: true,
                toggleable: false,
                render: (gallery) => gallery.title,
            },
        ],
        [t, rowOffset],
    );
}
