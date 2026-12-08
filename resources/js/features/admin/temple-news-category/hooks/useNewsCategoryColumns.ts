import { useMemo } from 'react';

import type { NewsCategory } from '@/features/admin/temple-news-category/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface UseNewsCategoryColumnsProps {
    rowOffset?: number;
}

export default function useNewsCategoryColumns({
    rowOffset = 0,
}: UseNewsCategoryColumnsProps = {}): DataTableColumn<NewsCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('templeNewsCategory.index'),
                sortable: false,
                toggleable: false,
                width: 72,
                render: (_category, index) => rowOffset + index + 1,
            },
            {
                accessor: 'news_category_name',
                title: t('templeNewsCategory.templeNewsCategoryName'),
                sortable: true,
                toggleable: false,
                render: (category) => category.news_category_name,
            },
        ],
        [t, rowOffset],
    );
}
