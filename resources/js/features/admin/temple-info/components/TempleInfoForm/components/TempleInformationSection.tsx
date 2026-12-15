import { Grid, Stack } from '@mantine/core';

import type {
    TempleInfoFormChange,
    TempleInfoFormData,
} from '@/features/admin/temple-info/components/TempleInfoForm/types';
import { useTranslation } from '@/shared/i18n';
import DateField from '@/shared/ui/forms/DateField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import TinyMCEEditor from '@/shared/ui/forms/TinyMCEEditor';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface TempleInformationSectionProps {
    value: TempleInfoFormData;
    errors: Partial<Record<keyof TempleInfoFormData, string>>;
    onChange: TempleInfoFormChange;
}

export default function TempleInformationSection({
    value,
    errors,
    onChange,
}: TempleInformationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.templeInformation')}
            description={t('cards.templeInformationDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            autoFocus
                            required
                            label={t('templeInfo.name')}
                            placeholder={t('templeInfo.namePlaceholder')}
                            maxLength={255}
                            value={value.name}
                            error={errors.name}
                            onChange={(event) => onChange('name', event.currentTarget.value)}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <TextField
                            required
                            label={t('templeInfo.slogan')}
                            placeholder={t('templeInfo.sloganPlaceholder')}
                            maxLength={200}
                            value={value.slogan}
                            error={errors.slogan}
                            onChange={(event) => onChange('slogan', event.currentTarget.value)}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextareaField
                            required
                            label={t('templeInfo.address')}
                            placeholder={t('templeInfo.addressPlaceholder')}
                            maxLength={500}
                            value={value.address}
                            error={errors.address}
                            onChange={(event) => onChange('address', event.currentTarget.value)}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <DateField
                            mode="year"
                            required
                            clearable
                            label={t('templeInfo.foundingYear')}
                            placeholder={t('templeInfo.foundingYearPlaceholder')}
                            value={value.founding_year || null}
                            error={errors.founding_year}
                            yearPickerProps={{
                                maxDate: new Date(),
                            }}
                            onChange={(nextValue) => onChange('founding_year', nextValue ?? '')}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <DateField
                            mode="time"
                            required
                            clearable
                            label={t('templeInfo.openHours')}
                            value={value.open_hours || null}
                            error={errors.open_hours}
                            onChange={(nextValue) => onChange('open_hours', nextValue ?? '')}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <DateField
                            mode="time"
                            required
                            clearable
                            label={t('templeInfo.closeHours')}
                            value={value.close_hours || null}
                            error={errors.close_hours}
                            onChange={(nextValue) => onChange('close_hours', nextValue ?? '')}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextareaField
                            label={t('templeInfo.description')}
                            placeholder={t('templeInfo.descriptionPlaceholder')}
                            maxLength={2000}
                            rows={3}
                            value={value.description}
                            error={errors.description}
                            onChange={(event) =>
                                onChange('description', event.currentTarget.value)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TinyMCEEditor
                            required
                            label={t('templeInfo.history')}
                            description={t('templeInfo.historyHint')}
                            placeholder={t('templeInfo.historyPlaceholder')}
                            value={value.history}
                            onChange={(nextValue) => onChange('history', nextValue)}
                            error={errors.history}
                            toolbar="full"
                            numberImage={2}
                            minHeight={420}
                            uploadContext="temple-info"
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
