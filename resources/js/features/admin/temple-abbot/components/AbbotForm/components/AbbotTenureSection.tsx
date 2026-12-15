import { Grid } from '@mantine/core';

import type {
    AbbotFormChange,
    AbbotFormData,
} from '@/features/admin/temple-abbot/components/AbbotForm/types';
import { useTranslation } from '@/shared/i18n';
import DateField from '@/shared/ui/forms/DateField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface AbbotTenureSectionProps {
    value: AbbotFormData;
    errors: Partial<Record<keyof AbbotFormData, string>>;
    onChange: AbbotFormChange;
}

export default function AbbotTenureSection({
    value,
    errors,
    onChange,
}: AbbotTenureSectionProps) {
    const { t } = useTranslation();
    const minYearDate = new Date(1800, 0, 1);
    const maxYearDate = new Date();

    return (
        <SectionCard
            title={t('cards.templeAbbotTenure')}
            description={t('cards.templeAbbotTenureDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 4 }}>
                    <DateField
                        mode="year"
                        required
                        clearable
                        label={t('templeAbbot.dateOfBirth')}
                        placeholder={t('templeAbbot.dateOfBirthPlaceholder')}
                        value={value.date_of_birth || null}
                        error={errors.date_of_birth}
                        yearPickerProps={{ minDate: minYearDate, maxDate: maxYearDate }}
                        onChange={(nextValue) => onChange('date_of_birth', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 4 }}>
                    <DateField
                        mode="year"
                        clearable
                        label={t('templeAbbot.ordinationYear')}
                        placeholder={t('templeAbbot.ordinationYearPlaceholder')}
                        value={value.ordination_year || null}
                        error={errors.ordination_year}
                        yearPickerProps={{ minDate: minYearDate, maxDate: maxYearDate }}
                        onChange={(nextValue) => onChange('ordination_year', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 4 }}>
                    <DateField
                        mode="year"
                        clearable
                        label={t('templeAbbot.dateOfDeath')}
                        placeholder={t('templeAbbot.dateOfDeathPlaceholder')}
                        value={value.date_of_death || null}
                        error={errors.date_of_death}
                        yearPickerProps={{ minDate: minYearDate, maxDate: maxYearDate }}
                        onChange={(nextValue) => onChange('date_of_death', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 4 }}>
                    <TextField
                        label={t('templeAbbot.tenure')}
                        placeholder={t('templeAbbot.tenurePlaceholder')}
                        maxLength={255}
                        value={value.tenure}
                        error={errors.tenure}
                        onChange={(event) => onChange('tenure', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 4 }}>
                    <DateField
                        mode="year"
                        clearable
                        label={t('templeAbbot.tenureStartYear')}
                        placeholder={t('templeAbbot.tenureStartYearPlaceholder')}
                        value={value.tenure_start_year || null}
                        error={errors.tenure_start_year}
                        yearPickerProps={{ minDate: minYearDate, maxDate: maxYearDate }}
                        onChange={(nextValue) => onChange('tenure_start_year', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 4 }}>
                    <DateField
                        mode="year"
                        clearable
                        label={t('templeAbbot.tenureEndYear')}
                        placeholder={t('templeAbbot.tenureEndYearPlaceholder')}
                        value={value.tenure_end_year || null}
                        error={errors.tenure_end_year}
                        yearPickerProps={{ minDate: minYearDate, maxDate: maxYearDate }}
                        onChange={(nextValue) => onChange('tenure_end_year', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeAbbot.lineageSect')}
                        placeholder={t('templeAbbot.lineageSectPlaceholder')}
                        maxLength={150}
                        value={value.lineage_sect}
                        error={errors.lineage_sect}
                        onChange={(event) => onChange('lineage_sect', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeAbbot.teacherName')}
                        placeholder={t('templeAbbot.teacherNamePlaceholder')}
                        maxLength={255}
                        value={value.teacher_name}
                        error={errors.teacher_name}
                        onChange={(event) => onChange('teacher_name', event.currentTarget.value)}
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
