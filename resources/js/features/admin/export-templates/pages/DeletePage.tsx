import type { ExportTemplateDeleteProps } from '@/features/admin/export-templates/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function DeletePage({
    item,
    urls,
}: ExportTemplateDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.exportTemplatesDeleteTitle')}
            moduleLabel={t('pageHeader.breadcrumbs.exportTemplates')}
            itemLabel={item.name || `#${item.id}`}
            itemDescription={item.description || item.slug}
            urls={urls}
        />
    );
}
