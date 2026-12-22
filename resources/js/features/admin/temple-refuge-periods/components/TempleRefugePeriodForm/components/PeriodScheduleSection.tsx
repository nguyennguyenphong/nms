import type { TempleRefugePeriodFormValues } from '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, NumberField, SectionCard } from '@/shared/ui';
import DateField from '@/shared/ui/forms/DateField';

interface PeriodScheduleSectionProps {
    data: TempleRefugePeriodFormValues;
    errors: Partial<Record<keyof TempleRefugePeriodFormValues, string>>;
    onChange: <K extends keyof TempleRefugePeriodFormValues>(
        key: K,
        value: TempleRefugePeriodFormValues[K],
    ) => void;
}

export default function PeriodScheduleSection({
    data,
    errors,
    onChange,
}: PeriodScheduleSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('templeRefugePeriods.scheduleSectionTitle')}
            description={t('templeRefugePeriods.scheduleSectionDescription')}
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <DateField
                        required
                        label={t('templeRefugePeriods.ceremonyDate')}
                        placeholder={t('templeRefugePeriods.ceremonyDatePlaceholder')}
                        value={data.ceremony_date || null}
                        error={errors.ceremony_date}
                        datePickerProps={{ minDate: new Date() }}
                        onChange={(value) =>
                            onChange(
                                'ceremony_date',
                                typeof value === 'string' ? value : '',
                            )
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <NumberField
                        label={t('templeRefugePeriods.maxParticipants')}
                        placeholder={t(
                            'templeRefugePeriods.maxParticipantsPlaceholder',
                        )}
                        min={1}
                        max={100000}
                        value={data.max_participants}
                        error={errors.max_participants}
                        onChange={(value) => onChange('max_participants', value)}
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <DateField
                        mode="datetime"
                        clearable
                        label={t('templeRefugePeriods.registrationStartAt')}
                        placeholder={t(
                            'templeRefugePeriods.registrationStartAtPlaceholder',
                        )}
                        value={data.registration_start_at || null}
                        error={errors.registration_start_at}
                        onChange={(value) =>
                            onChange(
                                'registration_start_at',
                                typeof value === 'string' ? value : '',
                            )
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <DateField
                        mode="datetime"
                        clearable
                        label={t('templeRefugePeriods.registrationEndAt')}
                        placeholder={t(
                            'templeRefugePeriods.registrationEndAtPlaceholder',
                        )}
                        value={data.registration_end_at || null}
                        error={errors.registration_end_at}
                        onChange={(value) =>
                            onChange(
                                'registration_end_at',
                                typeof value === 'string' ? value : '',
                            )
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
