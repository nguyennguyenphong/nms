import { Grid } from '@mantine/core';

import type { FundFormData } from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n';
import NumberField from '@/shared/ui/forms/NumberField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface FundInformationSectionProps {
    data: FundFormData;
    errors: Partial<Record<keyof FundFormData, string>>;
    onChange: <K extends keyof FundFormData>(field: K, value: FundFormData[K]) => void;
    onClearError: (field: keyof FundFormData) => void;
}

export default function FundInformationSection({
    data,
    errors,
    onChange,
    onClearError,
}: FundInformationSectionProps) {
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
            title={t('cards.donationFundFormTitle')}
            description={t('cards.donationFundFormDescription')}
            padding="md"
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 8 }}>
                    <TextField
                        label={t('input.labels.donationFundName')}
                        placeholder={t('input.placeholders.donationFundName')}
                        required
                        autoFocus
                        minLength={5}
                        maxLength={255}
                        value={data.fund_name}
                        error={errors.fund_name}
                        onChange={(event) => handleFieldChange('fund_name', event.currentTarget.value)}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 4 }}>
                    <NumberField
                        label={t('input.labels.displayOrder')}
                        placeholder={t('input.placeholders.displayOrder')}
                        min={1}
                        max={9998}
                        value={data.display_order}
                        error={errors.display_order}
                        onChange={(value) => handleFieldChange('display_order', value === '' ? '' : String(value))}
                    />
                </Grid.Col>
                <Grid.Col span={12}>
                    <TextField
                        label={t('input.labels.slug')}
                        placeholder={t('input.placeholders.slug')}
                        description={t('input.helptexts.slug')}
                        maxLength={255}
                        value={data.slug}
                        error={errors.slug}
                        onChange={(event) => handleFieldChange('slug', event.currentTarget.value)}
                    />
                </Grid.Col>
                <Grid.Col span={12}>
                    <TextareaField
                        label={t('input.labels.description')}
                        placeholder={t('input.placeholders.description')}
                        minRows={3}
                        autosize
                        maxLength={2000}
                        value={data.description}
                        error={errors.description}
                        onChange={(event) => handleFieldChange('description', event.currentTarget.value)}
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
