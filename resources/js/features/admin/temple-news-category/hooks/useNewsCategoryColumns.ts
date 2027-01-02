import { useMemo } from 'react';

import type { NewsCategory } from '@/features/admin/temple-news-category/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export default function useNewsCategoryColumns(): DataTableColumn<NewsCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'news_category_name',
                title: t('templeNewsCategory.templeNewsCategoryName'),
                sortable: true,
                toggleable: false,
                render: (category) => category.news_category_name,
            },
        ],
        [t],
    );
}
