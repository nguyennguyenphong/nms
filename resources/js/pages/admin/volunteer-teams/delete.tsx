import type { VolunteerTeamItem } from '@/features/admin/volunteer-teams/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

interface VolunteerTeamsDeleteProps {
    item: VolunteerTeamItem;
    urls: {
        index: string;
        show: string;
        delete: string;
    };
}

export default function VolunteerTeamsDelete({
    item,
    urls,
}: VolunteerTeamsDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.volunteerTeamsDeleteTitle')}
            moduleLabel={t('pageHeader.breadcrumbs.volunteerTeams')}
            itemLabel={item.team_name || `#${item.id}`}
            urls={urls}
        />
    );
}
