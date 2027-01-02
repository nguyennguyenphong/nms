import type { TempleHeroDeleteProps } from '@/features/admin/temple-heroes/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function TempleHeroDeletePage({
    item,
    urls,
}: TempleHeroDeleteProps) {
    const { t } = useTranslation();
    const displayTitle = String(item.title ?? `#${item.id}`);

    return (
        <AdminResourceDeletePage
            pageTitle={t('templeHeroes.deletePageTitle')}
            moduleLabel={t('pageHeader.breadcrumbs.templeHeroes')}
            itemLabel={displayTitle}
            urls={urls}
        />
    );
}
