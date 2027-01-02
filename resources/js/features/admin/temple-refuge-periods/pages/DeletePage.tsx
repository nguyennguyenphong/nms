import type { TempleRefugePeriodDeleteProps } from '@/features/admin/temple-refuge-periods/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function TempleRefugePeriodDeletePage({
    item,
    urls,
}: TempleRefugePeriodDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.templeRefugePeriodsDeleteTitle')}
            moduleLabel={t('pageHeader.breadcrumbs.templeRefugePeriods')}
            itemLabel={item.title || `#${item.id}`}
            urls={urls}
        />
    );
}
