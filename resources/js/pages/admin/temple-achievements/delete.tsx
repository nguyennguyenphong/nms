import type { TempleAchievementDeleteProps } from '@/features/admin/temple-achievements/types';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function TempleAchievementDelete({ item, urls }: TempleAchievementDeleteProps) {
    return (
        <AdminResourceDeletePage
            pageTitle="Xóa - Thành tựu chùa"
            moduleLabel="Thành tựu chùa"
            itemLabel={String(item.achievement_name ?? '#' + item.id)}
            urls={urls}
        />
    );
}
