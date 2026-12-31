import type { TempleWebAnnouncementItem } from '@/features/admin/temple-web-announcements/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

interface TempleWebAnnouncementsDeleteProps {
    item: TempleWebAnnouncementItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}

export default function TempleWebAnnouncementsDeletePage({
    item,
    urls,
}: TempleWebAnnouncementsDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.templeWebAnnouncementsDeleteTitle')}
            moduleLabel={t('pageHeader.breadcrumbs.templeWebAnnouncements')}
            itemLabel={item.title || `#${item.id}`}
            urls={urls}
        />
    );
}
