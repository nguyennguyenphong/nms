import type { TempleTagDeleteProps } from '@/features/admin/temple-tags/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function TempleTagDeletePage({
    item,
    urls,
}: TempleTagDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.templeTagsDeleteTitle')}
            moduleLabel={t('pageHeader.breadcrumbs.templeTags')}
            itemLabel={item.name}
            urls={urls}
        />
    );
}
