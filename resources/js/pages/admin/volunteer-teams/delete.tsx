import type { VolunteerTeamDeleteProps } from '@/features/admin/volunteer-teams/types';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function VolunteerTeamDelete({ item, urls }: VolunteerTeamDeleteProps) {
    return (
        <AdminResourceDeletePage
            pageTitle="Xóa - Đội tình nguyện"
            moduleLabel="Đội tình nguyện"
            itemLabel={String(item.team_name ?? '#' + item.id)}
            urls={urls}
        />
    );
}
