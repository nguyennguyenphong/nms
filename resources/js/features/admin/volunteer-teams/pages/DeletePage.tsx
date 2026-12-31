import type { VolunteerTeamItem } from '@/features/admin/volunteer-teams/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export interface VolunteerTeamsDeleteProps {
    item: VolunteerTeamItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}

export default function DeletePage({
    item,
    urls,
}: VolunteerTeamsDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.volunteerTeamsDeleteTitle')}
            moduleLabel={t('pageHeader.breadcrumbs.volunteerTeams')}
            itemLabel={item.team_name || `#${item.id}`}
            itemDescription={item.description || item.leader_name}
            urls={urls}
        />
    );
}
