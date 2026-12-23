import {
    AssignmentDetailsSection,
    AssignmentScheduleSection,
} from '@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm/components';
import { useVolunteerAssignmentForm } from '@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm/hooks';
import type { VolunteerAssignmentFormProps } from '@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppStack } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';

export default function VolunteerAssignmentForm({
    item,
    teamOptions,
    eventOptions,
    buddhistOptions,
    statusOptions,
    selectOptionsUrl,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: VolunteerAssignmentFormProps) {
    const { t } = useTranslation();
    const {
        data,
        setData,
        processing,
        errors,
        dynamicTeams,
        dynamicEvents,
        dynamicBuddhists,
        setTeamSearch,
        setEventSearch,
        setBuddhistSearch,
        handleSubmit,
    } = useVolunteerAssignmentForm({
        item,
        teamOptions,
        eventOptions,
        buddhistOptions,
        selectOptionsUrl,
        actionUrl,
        method,
    });

    return (
        <form onSubmit={handleSubmit} noValidate>
            <AppStack gap="md">
                <AssignmentDetailsSection
                    data={data}
                    errors={errors}
                    teamOptions={dynamicTeams}
                    eventOptions={dynamicEvents}
                    buddhistOptions={dynamicBuddhists}
                    onTeamSearchChange={setTeamSearch}
                    onEventSearchChange={setEventSearch}
                    onBuddhistSearchChange={setBuddhistSearch}
                    onChange={setData}
                />

                <AssignmentScheduleSection
                    data={data}
                    errors={errors}
                    statusOptions={statusOptions}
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
