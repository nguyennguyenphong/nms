import type { VolunteerAssignmentDeleteProps } from '@/features/admin/volunteer-assignments/types';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export default function VolunteerAssignmentDelete({ item, urls }: VolunteerAssignmentDeleteProps) {
    return (
        <AdminResourceDeletePage
            pageTitle="Xóa - Phân công tình nguyện"
            moduleLabel="Phân công tình nguyện"
            itemLabel={String(item.task_description ?? '#' + item.id)}
            urls={urls}
        />
    );
}
