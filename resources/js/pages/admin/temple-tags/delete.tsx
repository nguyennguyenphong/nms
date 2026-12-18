import type { TempleTagDeleteProps } from '@/features/admin/temple-tags/types';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function TempleTagDelete({ item, urls }: TempleTagDeleteProps) {
    return (
        <AdminResourceDeletePage
            pageTitle="Xóa - Thẻ nội dung (Tags)"
            moduleLabel="Thẻ nội dung (Tags)"
            itemLabel={String(item.name ?? '#' + item.id)}
            urls={urls}
        />
    );
}
