import type { TempleAchievementDeleteProps } from '@/features/admin/temple-achievements/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function TempleAchievementDeletePage({
    item,
    urls,
}: TempleAchievementDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.templeAchievementsDeleteTitle')}
            moduleLabel={t('pageHeader.breadcrumbs.templeAchievements')}
            itemLabel={item.achievement_name}
            urls={urls}
        />
    );
}
