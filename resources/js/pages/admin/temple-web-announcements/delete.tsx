import type { TempleWebAnnouncementDeleteProps } from '@/features/admin/temple-web-announcements/types';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function TempleWebAnnouncementDelete({ item, urls }: TempleWebAnnouncementDeleteProps) {
    return (
        <AdminResourceDeletePage
            pageTitle="Xóa - Thông báo Website"
            moduleLabel="Thông báo Website"
            itemLabel={String(item.title ?? '#' + item.id)}
            urls={urls}
        />
    );
}
