import type { AssignmentSectionProps } from '@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm/types';
import type { SelectOption } from '@/features/admin/volunteer-assignments/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, SectionCard, TextareaField, TextField } from '@/shared/ui';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';

interface AssignmentDetailsSectionProps extends AssignmentSectionProps {
    teamOptions: SelectOption[];
    eventOptions: SelectOption[];
    buddhistOptions: SelectOption[];
    onTeamSearchChange: (value: string) => void;
    onEventSearchChange: (value: string) => void;
    onBuddhistSearchChange: (value: string) => void;
}

export default function AssignmentDetailsSection({
    data,
    errors,
    teamOptions,
    eventOptions,
    buddhistOptions,
    onTeamSearchChange,
    onEventSearchChange,
    onBuddhistSearchChange,
    onChange,
}: AssignmentDetailsSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('volunteerAssignments.detailsTitle')}
            description={t('volunteerAssignments.detailsDescription')}
            padding="md"
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <AppCombobox
                        required
                        searchable
                        autoFocus
                        clearable
                        label={t('volunteerAssignments.team')}
                        placeholder={t('volunteerAssignments.teamPlaceholder')}
                        description={t('volunteerAssignments.teamHelpText')}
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
                        label={t('volunteerAssignments.buddhist')}
                        placeholder={t(
                            'volunteerAssignments.buddhistPlaceholder',
                        )}
                        description={t('volunteerAssignments.buddhistHelpText')}
                        data={buddhistOptions}
                        value={data.buddhist_id || null}
                        error={errors.buddhist_id}
                        onSearchChange={onBuddhistSearchChange}
                        onChange={(value) =>
                            onChange('buddhist_id', value ?? '')
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <AppCombobox
                        searchable
                        clearable
                        label={t('volunteerAssignments.event')}
                        placeholder={t('volunteerAssignments.eventPlaceholder')}
                        description={t('volunteerAssignments.eventHelpText')}
                        data={eventOptions}
                        value={data.event_id || null}
                        error={errors.event_id}
                        onSearchChange={onEventSearchChange}
                        onChange={(value) => onChange('event_id', value ?? '')}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('volunteerAssignments.slug')}
                        placeholder={t('volunteerAssignments.slugPlaceholder')}
                        description={t('volunteerAssignments.slugHelpText')}
                        value={data.slug}
                        error={errors.slug}
                        onChange={(event) =>
                            onChange('slug', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={12}>
                    <TextareaField
                        required
                        autosize
                        minRows={3}
                        label={t('volunteerAssignments.taskDescription')}
                        placeholder={t(
                            'volunteerAssignments.taskDescriptionPlaceholder',
                        )}
                        value={data.task_description}
                        error={errors.task_description}
                        onChange={(event) =>
                            onChange(
                                'task_description',
                                event.currentTarget.value,
                            )
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
