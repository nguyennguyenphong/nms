import type { TempleMenuDeleteProps } from '@/features/admin/temple-menus/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function TempleMenuDeletePage({
    item,
    urls,
}: TempleMenuDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.templeMenusDeleteTitle')}
            moduleLabel={t('pageHeader.breadcrumbs.templeMenus')}
            itemLabel={String(item.title ?? `#${item.id}`)}
            urls={urls}
        />
    );
}
