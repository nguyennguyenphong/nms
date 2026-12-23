import type { MemberSectionProps } from '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm/types';
import type { SelectOption } from '@/features/admin/volunteer-team-members/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, SectionCard } from '@/shared/ui';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';

interface MemberAssignmentSectionProps extends MemberSectionProps {
    teamOptions: SelectOption[];
    buddhistOptions: SelectOption[];
    onTeamSearchChange: (value: string) => void;
    onBuddhistSearchChange: (value: string) => void;
}

export default function MemberAssignmentSection({
    data,
    errors,
    teamOptions,
    buddhistOptions,
    onTeamSearchChange,
    onBuddhistSearchChange,
    onChange,
}: MemberAssignmentSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('volunteerTeamMembers.formTitle')}
            description={t('volunteerTeamMembers.formDescription')}
            padding="md"
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <AppCombobox
                        required
                        searchable
                        autoFocus
                        clearable
                        label={t('volunteerTeamMembers.team')}
                        placeholder={t('volunteerTeamMembers.teamPlaceholder')}
                        description={t('volunteerTeamMembers.teamHelpText')}
                        data={teamOptions}
                        value={data.team_id || null}
                        error={errors.team_id}
                        onSearchChange={onTeamSearchChange}
                        onChange={(value) => onChange('team_id', value ?? '')}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <AppCombobox
                        required
                        searchable
                        clearable
                        label={t('volunteerTeamMembers.buddhist')}
                        placeholder={t(
                            'volunteerTeamMembers.buddhistPlaceholder',
                        )}
                        description={t('volunteerTeamMembers.buddhistHelpText')}
                        data={buddhistOptions}
                        value={data.buddhist_id || null}
                        error={errors.buddhist_id}
                        onSearchChange={onBuddhistSearchChange}
                        onChange={(value) =>
                            onChange('buddhist_id', value ?? '')
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
