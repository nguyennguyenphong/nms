import type { TempleMenuDeleteProps } from '@/features/admin/temple-menus/types';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function TempleMenuDelete({ item, urls }: TempleMenuDeleteProps) {
    return (
        <AdminResourceDeletePage
            pageTitle="Xóa - Menu hệ thống"
            moduleLabel="Menu hệ thống"
            itemLabel={String(item.title ?? '#' + item.id)}
            urls={urls}
        />
    );
}
