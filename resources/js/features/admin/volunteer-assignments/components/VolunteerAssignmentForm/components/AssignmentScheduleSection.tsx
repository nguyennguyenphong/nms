import type { AssignmentSectionProps } from '@/features/admin/volunteer-assignments/components/VolunteerAssignmentForm/types';
import type { SelectOption } from '@/features/admin/volunteer-assignments/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, SectionCard, SelectField } from '@/shared/ui';
import DateField from '@/shared/ui/forms/DateField';

interface AssignmentScheduleSectionProps extends AssignmentSectionProps {
    statusOptions: SelectOption[];
}

export default function AssignmentScheduleSection({
    data,
    errors,
    statusOptions,
    onChange,
}: AssignmentScheduleSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('volunteerAssignments.scheduleTitle')}
            description={t('volunteerAssignments.scheduleDescription')}
            padding="md"
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <DateField
                        mode="datetime"
                        required
                        clearable
                        label={t('volunteerAssignments.shiftStart')}
                        placeholder={t(
                            'volunteerAssignments.shiftStartPlaceholder',
                        )}
                        value={data.shift_start || null}
                        error={errors.shift_start}
                        dateTimePickerProps={{
                            timePickerProps: { format: '24h' },
                        }}
                        onChange={(value) =>
                            onChange('shift_start', value ?? '')
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <DateField
                        mode="datetime"
                        required
                        clearable
                        label={t('volunteerAssignments.shiftEnd')}
                        placeholder={t(
                            'volunteerAssignments.shiftEndPlaceholder',
                        )}
                        value={data.shift_end || null}
                        error={errors.shift_end}
                        dateTimePickerProps={{
                            timePickerProps: { format: '24h' },
                        }}
                        onChange={(value) => onChange('shift_end', value ?? '')}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <SelectField
                        required
                        label={t('volunteerAssignments.status')}
                        placeholder={t('volunteerAssignments.statusPlaceholder')}
                        data={statusOptions}
                        value={data.status || null}
                        error={errors.status}
                        onChange={(value) =>
                            onChange('status', value ?? 'assigned')
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
