import type { TempleRefugeRegistrationFormValues } from '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/types';
import type { SelectOption } from '@/features/admin/temple-refuge-registrations/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    SectionCard,
    SelectField,
    TextareaField,
    TextField,
} from '@/shared/ui';
import DateField from '@/shared/ui/forms/DateField';

interface RefugeApplicantSectionProps {
    data: TempleRefugeRegistrationFormValues;
    errors: Partial<Record<keyof TempleRefugeRegistrationFormValues, string>>;
    buddhistOptions: SelectOption[];
    genderOptions: SelectOption[];
    onChange: <K extends keyof TempleRefugeRegistrationFormValues>(
        key: K,
        value: TempleRefugeRegistrationFormValues[K],
    ) => void;
}

export default function RefugeApplicantSection({
    data,
    errors,
    buddhistOptions,
    genderOptions,
    onChange,
}: RefugeApplicantSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('templeRefugeRegistrations.applicantSectionTitle')}
            description={t('templeRefugeRegistrations.applicantSectionDescription')}
        >
            <AppGrid align="flex-end">
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        autoFocus
                        label={t('templeRefugeRegistrations.fullName')}
                        placeholder={t('templeRefugeRegistrations.fullNamePlaceholder')}
                        description={t('templeRefugeRegistrations.fullNameHelpText')}
                        value={data.full_name}
                        error={errors.full_name}
                        maxLength={255}
                        onChange={(event) =>
                            onChange('full_name', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeRefugeRegistrations.slug')}
                        placeholder={t('templeRefugeRegistrations.slugPlaceholder')}
                        description={t('templeRefugeRegistrations.slugHelpText')}
                        value={data.slug}
                        error={errors.slug}
                        maxLength={255}
                        onChange={(event) =>
                            onChange('slug', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        label={t('templeRefugeRegistrations.gender')}
                        placeholder={t('templeRefugeRegistrations.genderPlaceholder')}
                        data={genderOptions}
                        value={data.gender || null}
                        error={errors.gender}
                        onChange={(value) => onChange('gender', value ?? 'male')}
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <DateField
                        required
                        label={t('templeRefugeRegistrations.dateOfBirth')}
                        placeholder={t('templeRefugeRegistrations.dateOfBirthPlaceholder')}
                        value={data.date_of_birth || null}
                        error={errors.date_of_birth}
                        datePickerProps={{ maxDate: new Date() }}
                        onChange={(value) =>
                            onChange(
                                'date_of_birth',
                                typeof value === 'string' ? value : '',
                            )
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        label={t('templeRefugeRegistrations.phone')}
                        placeholder={t('templeRefugeRegistrations.phonePlaceholder')}
                        description={t('templeRefugeRegistrations.phoneHelpText')}
                        value={data.phone}
                        error={errors.phone}
                        maxLength={20}
                        onChange={(event) =>
                            onChange('phone', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeRefugeRegistrations.email')}
                        placeholder={t('templeRefugeRegistrations.emailPlaceholder')}
                        value={data.email}
                        error={errors.email}
                        maxLength={255}
                        onChange={(event) =>
                            onChange('email', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={12}>
                    <SelectField
                        searchable
                        clearable
                        label={t('templeRefugeRegistrations.buddhist')}
                        placeholder={t('templeRefugeRegistrations.buddhistPlaceholder')}
                        description={t('templeRefugeRegistrations.buddhistHelpText')}
                        data={buddhistOptions}
                        value={data.buddhist_id || null}
                        error={errors.buddhist_id}
                        onChange={(value) => onChange('buddhist_id', value ?? '')}
                    />
                </AppGrid.Col>

                <AppGrid.Col span={12}>
                    <TextareaField
                        required
                        label={t('templeRefugeRegistrations.address')}
                        placeholder={t('templeRefugeRegistrations.addressPlaceholder')}
                        value={data.address}
                        error={errors.address}
                        rows={2}
                        maxLength={1000}
                        onChange={(event) =>
                            onChange('address', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
