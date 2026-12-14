import { Grid, Stack } from '@mantine/core';

import type {
    CharityActivityFormChange,
    CharityActivityFormData,
} from '@/features/admin/charity-activity/components/CharityActivityForm/types';
import { useTranslation } from '@/shared/i18n';
import DateField from '@/shared/ui/forms/DateField/DateField';
import NumberField from '@/shared/ui/forms/NumberField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface ActivityScheduleSectionProps {
    value: CharityActivityFormData;
    errors: Partial<Record<keyof CharityActivityFormData, string>>;
    onChange: CharityActivityFormChange;
}

export default function ActivityScheduleSection({
    value,
    errors,
    onChange,
}: ActivityScheduleSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('charityActivity.sectionScheduleTitle')}
            description={t('charityActivity.sectionScheduleDescription')}
            padding="md"
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <DateField
                            mode="date"
                            label={t('input.labels.startDate')}
                            placeholder={t('input.placeholders.startDate')}
                            value={value.start_date || null}
                            onChange={(nextValue) => {
                                const nextStart = nextValue ?? '';
                                onChange('start_date', nextStart);
                                if (nextStart && value.end_date && value.end_date < nextStart) {
                                    onChange('end_date', '');
                                }
                            }}
                            error={errors.start_date}
                            clearable
                            datePickerProps={{
                                valueFormat: 'DD-MM-YYYY',
                                clearable: true,
                            }}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <DateField
                            mode="date"
                            label={t('input.labels.endDate')}
                            placeholder={t('input.placeholders.endDate')}
                            value={value.end_date || null}
                            onChange={(nextValue) => onChange('end_date', nextValue ?? '')}
                            error={errors.end_date}
                            clearable
                            datePickerProps={{
                                valueFormat: 'DD-MM-YYYY',
                                clearable: true,
                                minDate: value.start_date ? new Date(value.start_date) : undefined,
                            }}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextareaField
                            label={t('charityActivity.address')}
                            placeholder={t('charityActivity.addressPlaceholder')}
                            value={value.address}
                            onChange={(e) => onChange('address', e.currentTarget.value)}
                            error={errors.address}
                            maxLength={255}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <NumberField
                            label={t('charityActivity.targetAmount')}
                            placeholder={t('charityActivity.targetAmountPlaceholder')}
                            value={value.target_amount}
                            onChange={(val) => onChange('target_amount', val ?? '')}
                            error={errors.target_amount}
                            min={0}
                            thousandSeparator=","
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
