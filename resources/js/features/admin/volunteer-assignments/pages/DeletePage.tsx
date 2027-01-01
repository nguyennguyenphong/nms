import type { VolunteerAssignmentItem } from '@/features/admin/volunteer-assignments/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export interface VolunteerAssignmentsDeleteProps {
    item: VolunteerAssignmentItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}

export default function VolunteerAssignmentsDeletePage({
    item,
    urls,
}: VolunteerAssignmentsDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.volunteerAssignmentsDeleteTitle')}
            moduleLabel={t('pageHeader.breadcrumbs.volunteerAssignments')}
            itemLabel={item.task_description || `#${item.id}`}
            urls={urls}
        />
    );
}
