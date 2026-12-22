import type { TempleRefugeRegistrationFormValues } from '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/types';
import type { PeriodSelectOption } from '@/features/admin/temple-refuge-registrations/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, SectionCard, SelectField, TextField } from '@/shared/ui';
import DateField from '@/shared/ui/forms/DateField';

interface RefugeCeremonySectionProps {
    data: TempleRefugeRegistrationFormValues;
    errors: Partial<Record<keyof TempleRefugeRegistrationFormValues, string>>;
    periodOptions: PeriodSelectOption[];
    onChange: <K extends keyof TempleRefugeRegistrationFormValues>(
        key: K,
        value: TempleRefugeRegistrationFormValues[K],
    ) => void;
}

export default function RefugeCeremonySection({
    data,
    errors,
    periodOptions,
    onChange,
}: RefugeCeremonySectionProps) {
    const { t } = useTranslation();
    const isApprovedOrCompleted =
        data.status === 'approved' || data.status === 'completed';
    const isCompleted = data.status === 'completed';

    return (
        <SectionCard
            title={t('templeRefugeRegistrations.ceremonySectionTitle')}
            description={t('templeRefugeRegistrations.ceremonySectionDescription')}
        >
            <AppGrid align="flex-end">
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        searchable
                        clearable
                        label={t('templeRefugeRegistrations.period')}
                        placeholder={t('templeRefugeRegistrations.periodPlaceholder')}
                        description={t('templeRefugeRegistrations.periodHelpText')}
                        data={periodOptions}
                        value={data.period_id || null}
                        error={errors.period_id}
                        onChange={(value) => {
                            onChange('period_id', value ?? '');
                            const selected = periodOptions.find((p) => p.value === value);
                            if (selected?.ceremony_date) {
                                onChange('ceremony_date', selected.ceremony_date);
                            }
                            if (selected?.refuge_master && !data.refuge_master) {
                                onChange('refuge_master', selected.refuge_master);
                            }
                        }}
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <DateField
                        required
                        label={t('templeRefugeRegistrations.ceremonyDate')}
                        placeholder={t('templeRefugeRegistrations.ceremonyDatePlaceholder')}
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
                    <TextField
                        label={t('templeRefugeRegistrations.desiredDharmaName')}
                        placeholder={t(
                            'templeRefugeRegistrations.desiredDharmaNamePlaceholder',
                        )}
                        value={data.desired_dharma_name}
                        error={errors.desired_dharma_name}
                        maxLength={100}
                        onChange={(event) =>
                            onChange('desired_dharma_name', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>

                {isApprovedOrCompleted && (
                    <>
                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                            <TextField
                                required={isCompleted}
                                label={t('templeRefugeRegistrations.assignedDharmaName')}
                                placeholder={t(
                                    'templeRefugeRegistrations.assignedDharmaNamePlaceholder',
                                )}
                                value={data.assigned_dharma_name}
                                error={errors.assigned_dharma_name}
                                maxLength={100}
                                onChange={(event) =>
                                    onChange(
                                        'assigned_dharma_name',
                                        event.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>

                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                            <TextField
                                required={isCompleted}
                                label={t('templeRefugeRegistrations.refugeMaster')}
                                placeholder={t(
                                    'templeRefugeRegistrations.refugeMasterPlaceholder',
                                )}
                                value={data.refuge_master}
                                error={errors.refuge_master}
                                maxLength={255}
                                onChange={(event) =>
                                    onChange('refuge_master', event.currentTarget.value)
                                }
                            />
                        </AppGrid.Col>

                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                            <TextField
                                label={t('templeRefugeRegistrations.certificateNumber')}
                                placeholder={t(
                                    'templeRefugeRegistrations.certificateNumberPlaceholder',
                                )}
                                value={data.certificate_number}
                                error={errors.certificate_number}
                                maxLength={50}
                                onChange={(event) =>
                                    onChange(
                                        'certificate_number',
                                        event.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                    </>
                )}
            </AppGrid>
        </SectionCard>
    );
}
