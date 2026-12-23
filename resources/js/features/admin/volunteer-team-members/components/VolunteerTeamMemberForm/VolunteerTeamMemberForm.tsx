import {
    MemberAssignmentSection,
    MemberScheduleSection,
} from '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm/components';
import { useVolunteerTeamMemberForm } from '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm/hooks';
import type { VolunteerTeamMemberFormProps } from '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppStack } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';

export default function VolunteerTeamMemberForm({
    item,
    teamOptions,
    buddhistOptions,
    selectOptionsUrl,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: VolunteerTeamMemberFormProps) {
    const { t } = useTranslation();
    const {
        data,
        setData,
        processing,
        errors,
        dynamicTeams,
        dynamicBuddhists,
        setTeamSearch,
        setBuddhistSearch,
        handleSubmit,
    } = useVolunteerTeamMemberForm({
        item,
        teamOptions,
        buddhistOptions,
        selectOptionsUrl,
        actionUrl,
        method,
    });

    return (
        <form onSubmit={handleSubmit} noValidate>
            <AppStack gap="md">
                <MemberAssignmentSection
                    data={data}
                    errors={errors}
                    teamOptions={dynamicTeams}
                    buddhistOptions={dynamicBuddhists}
                    onTeamSearchChange={setTeamSearch}
                    onBuddhistSearchChange={setBuddhistSearch}
                    onChange={setData}
                />

                <MemberScheduleSection
                    data={data}
                    errors={errors}
                    onChange={setData}
                />

                <AppActions
                    back={{ href: cancelUrl, label: t('actions.backToList') }}
                    save={{ loading: processing, label: t('actions.save') }}
                    delete={
                        item && deleteConfirmationUrl
                            ? {
                                show: true,
                                href: deleteConfirmationUrl,
                                label: t('actions.delete'),
                            }
                            : false
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </AppStack>
        </form>
    );
}
