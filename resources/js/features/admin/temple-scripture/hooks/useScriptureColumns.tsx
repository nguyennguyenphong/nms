import type { TempleScripture } from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n/useTranslation';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

export default function useScriptureColumns(): DataTableColumn<TempleScripture>[] {
    const { t } = useTranslation();

    return [
        {
            accessor: 'index',
            title: t('templeScripture.index'),
            sortable: false,
            toggleable: false,
            render: (_scripture, index) => index + 1,
        },
        {
            accessor: 'title',
            title: t('templeScripture.title'),
            sortable: true,
            toggleable: false,
            render: (scripture) => scripture.title,
        },
    ];
}
