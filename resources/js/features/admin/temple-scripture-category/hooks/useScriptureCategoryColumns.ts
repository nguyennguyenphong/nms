import { useMemo } from 'react';

import type { ScriptureCategory } from '@/features/admin/temple-scripture-category/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export default function useScriptureCategoryColumns(): DataTableColumn<ScriptureCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'scripture_category_name',
                title: t('templeScriptureCategory.scriptureCategoryName'),
                sortable: true,
                toggleable: false,
                render: (category) => category.scripture_category_name,
            },
        ],
        [t],
    );
}
