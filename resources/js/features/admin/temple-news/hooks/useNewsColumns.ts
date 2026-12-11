import { useMemo } from 'react';

import type { TempleNews } from '@/features/admin/temple-news/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseNewsColumnsProps {
    rowOffset?: number;
}

export default function useNewsColumns({
    rowOffset = 0,
}: UseNewsColumnsProps = {}): DataTableColumn<TempleNews>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('templeNews.index'),
                sortable: false,
                toggleable: false,
                width: 72,
                render: (_item, index) => rowOffset + index + 1,
            },
            {
                accessor: 'title',
                title: t('templeNews.newsTitle'),
                sortable: true,
                toggleable: false,
                render: (item) => item.title,
            },
        ],
        [t, rowOffset],
    );
}
