import { Grid } from '@mantine/core';

import type { FundFormData } from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n';
import DateField from '@/shared/ui/forms/DateField';
import NumberField from '@/shared/ui/forms/NumberField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface FundFinancialScheduleSectionProps {
    data: FundFormData;
    errors: Partial<Record<keyof FundFormData, string>>;
    onChange: <K extends keyof FundFormData>(field: K, value: FundFormData[K]) => void;
    onClearError: (field: keyof FundFormData) => void;
}

export default function FundFinancialScheduleSection({
    data,
    errors,
    onChange,
    onClearError,
}: FundFinancialScheduleSectionProps) {
    const { t } = useTranslation();

    const handleFieldChange = <K extends keyof FundFormData>(
        field: K,
        value: FundFormData[K],
    ) => {
        onChange(field, value);
        if (errors[field]) {
            onClearError(field);
        }
    };

    return (
        <SectionCard
            title={t('cards.donationFundScheduleTitle')}
            description={t('cards.donationFundScheduleDescription')}
            padding="md"
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <NumberField
                        label={t('input.labels.goalAmount')}
                        placeholder={t('input.placeholders.goalAmount')}
                        min={0}
                        thousandSeparator=","
                        value={data.goal_amount}
                        error={errors.goal_amount}
                        onChange={(value) => handleFieldChange('goal_amount', value === '' ? '' : String(value))}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <NumberField
                        label={t('input.labels.raisedAmount')}
                        placeholder={t('input.placeholders.raisedAmount')}
                        min={0}
                        thousandSeparator=","
                        value={data.raised_amount}
                        error={errors.raised_amount}
                        onChange={(value) => handleFieldChange('raised_amount', value === '' ? '' : String(value))}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <DateField
                        mode="date"
                        label={t('input.labels.startDate')}
                        placeholder={t('input.placeholders.startDate')}
                        clearable
                        value={data.start_date}
                        error={errors.start_date}
                        onChange={(value) => handleFieldChange('start_date', value)}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <DateField
                        mode="date"
                        label={t('input.labels.endDate')}
                        placeholder={t('input.placeholders.endDate')}
                        clearable
                        value={data.end_date}
                        error={errors.end_date}
                        onChange={(value) => handleFieldChange('end_date', value)}
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
