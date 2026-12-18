import type { TempleHeroDeleteProps } from '@/features/admin/temple-heroes/types';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function TempleHeroDelete({ item, urls }: TempleHeroDeleteProps) {
    return (
        <AdminResourceDeletePage
            pageTitle="Xóa - Banner Hero"
            moduleLabel="Banner Hero"
            itemLabel={String(item.title ?? '#' + item.id)}
            urls={urls}
        />
    );
}
