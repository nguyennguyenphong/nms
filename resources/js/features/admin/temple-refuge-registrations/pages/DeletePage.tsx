import type { TempleRefugeRegistrationDeleteProps } from '@/features/admin/temple-refuge-registrations/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function TempleRefugeRegistrationDeletePage({
    item,
    urls,
}: TempleRefugeRegistrationDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.templeRefugeRegistrationsDeleteTitle')}
            moduleLabel={t('pageHeader.breadcrumbs.templeRefugeRegistrations')}
            itemLabel={item.full_name || `#${item.id}`}
            urls={urls}
        />
    );
}
