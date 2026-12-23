import type { MemberSectionProps } from '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, SectionCard, SwitchField } from '@/shared/ui';
import DateField from '@/shared/ui/forms/DateField/DateField';

export default function MemberScheduleSection({
    data,
    errors,
    onChange,
}: MemberSectionProps) {
    const { t } = useTranslation();

    const minLeftDate = data.joined_at
        ? new Date(new Date(data.joined_at).getTime() + 86400000)
        : undefined;

    return (
        <SectionCard
            title={t('volunteerTeamMembers.joinedAt')}
            description={t('volunteerTeamMembers.isActiveHelpText')}
            padding="md"
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <DateField
                        required
                        mode="date"
                        label={t('volunteerTeamMembers.joinedAt')}
                        placeholder={t(
                            'volunteerTeamMembers.joinedAtPlaceholder',
                        )}
                        value={data.joined_at || null}
                        error={errors.joined_at}
                        onChange={(nextValue) =>
                            onChange('joined_at', nextValue ?? '')
                        }
                        datePickerProps={{ clearable: false }}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <DateField
                        mode="date"
                        label={t('volunteerTeamMembers.leftAt')}
                        placeholder={t(
                            'volunteerTeamMembers.leftAtPlaceholder',
                        )}
                        value={data.left_at || null}
                        error={errors.left_at}
                        onChange={(nextValue) =>
                            onChange('left_at', nextValue ?? '')
                        }
                        datePickerProps={{
                            minDate: minLeftDate,
                            clearable: true,
                        }}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={12}>
                    <SwitchField
                        label={t('volunteerTeamMembers.isActive')}
                        description={t(
                            'volunteerTeamMembers.isActiveHelpText',
                        )}
                        checked={data.is_active}
                        onChange={(event) =>
                            onChange('is_active', event.currentTarget.checked)
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
