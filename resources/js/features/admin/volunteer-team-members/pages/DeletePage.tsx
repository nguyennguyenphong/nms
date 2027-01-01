import type { VolunteerTeamMemberItem } from '@/features/admin/volunteer-team-members/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export interface VolunteerTeamMembersDeleteProps {
    item: VolunteerTeamMemberItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}

export default function VolunteerTeamMembersDeletePage({
    item,
    urls,
}: VolunteerTeamMembersDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.volunteerTeamMembersDeleteTitle')}
            moduleLabel={t('pageHeader.breadcrumbs.volunteerTeamMembers')}
            itemLabel={item.buddhist_name || `#${item.id}`}
            urls={urls}
        />
    );
}
