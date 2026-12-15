import { Grid } from '@mantine/core';

import type {
    MonasticFormChange,
    MonasticFormData,
} from '@/features/admin/monastic/components/MonasticForm/types';
import { useTranslation } from '@/shared/i18n';
import DateField from '@/shared/ui/forms/DateField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface MonasticLineageSectionProps {
    value: MonasticFormData;
    errors: Partial<Record<keyof MonasticFormData, string>>;
    onChange: MonasticFormChange;
}

export default function MonasticLineageSection({
    value,
    errors,
    onChange,
}: MonasticLineageSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.monasticLineage')}
            description={t('cards.monasticLineageDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('monastic.lineageSect')}
                        placeholder={t('monastic.lineageSectPlaceholder')}
                        maxLength={150}
                        value={value.lineage_sect}
                        error={errors.lineage_sect}
                        onChange={(event) => onChange('lineage_sect', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('monastic.teacherName')}
                        placeholder={t('monastic.teacherNamePlaceholder')}
                        maxLength={255}
                        value={value.teacher_name}
                        error={errors.teacher_name}
                        onChange={(event) => onChange('teacher_name', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={12}>
                    <TextField
                        label={t('monastic.educationLevel')}
                        placeholder={t('monastic.educationLevelPlaceholder')}
                        maxLength={500}
                        value={value.education_level}
                        error={errors.education_level}
                        onChange={(event) =>
                            onChange('education_level', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <DateField
                        mode="date"
                        clearable
                        label={t('monastic.ordinationDate')}
                        placeholder={t('monastic.ordinationDatePlaceholder')}
                        value={value.ordination_date || null}
                        error={errors.ordination_date}
                        datePickerProps={{
                            maxDate: new Date(),
                        }}
                        onChange={(nextValue) => onChange('ordination_date', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <DateField
                        mode="date"
                        clearable
                        label={t('monastic.preceptDate')}
                        placeholder={t('monastic.preceptDatePlaceholder')}
                        value={value.precept_date || null}
                        error={errors.precept_date}
                        datePickerProps={{
                            maxDate: new Date(),
                        }}
                        onChange={(nextValue) => onChange('precept_date', nextValue ?? '')}
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
