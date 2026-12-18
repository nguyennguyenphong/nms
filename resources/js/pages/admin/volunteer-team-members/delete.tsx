import type { VolunteerTeamMemberDeleteProps } from '@/features/admin/volunteer-team-members/types';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function VolunteerTeamMemberDelete({ item, urls }: VolunteerTeamMemberDeleteProps) {
    return (
        <AdminResourceDeletePage
            pageTitle="Xóa - Thành viên đội tình nguyện"
            moduleLabel="Thành viên đội tình nguyện"
            itemLabel={String(item.buddhist_name ?? '#' + item.id)}
            urls={urls}
        />
    );
}
