import { NumberInput, SimpleGrid, Stack } from '@mantine/core';

import type {
    DonationFormData,
    SelectOption,
} from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import SelectField from '@/shared/ui/forms/SelectField';
import TextAreaField from '@/shared/ui/forms/TextAreaField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface DonationTransactionSectionProps {
    data: DonationFormData;
    errors: Partial<Record<keyof DonationFormData, string>>;
    funds: SelectOption[];
    paymentMethods: SelectOption[];
    onChange: <K extends keyof DonationFormData>(
        key: K,
        value: DonationFormData[K],
    ) => void;
}

export default function DonationTransactionSection({
    data,
    errors,
    funds,
    paymentMethods,
    onChange,
}: DonationTransactionSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('donation.formTransactionTitle')}
            description={t('donation.formTransactionDescription')}
        >
            <Stack gap="md">
                <SimpleGrid cols={{ base: 1, sm: 2 }} spacing="md" style={{ alignItems: 'flex-start' }}>
                    <SelectField
                        label={t('donation.fund')}
                        placeholder={t('donation.fundPlaceholder')}
                        required
                        data={funds}
                        value={data.fund_id || null}
                        error={errors.fund_id}
                        onChange={(value) => onChange('fund_id', value ?? '')}
                        searchable
                    />

                    <NumberInput
                        label={t('donation.amount')}
                        placeholder={t('donation.amountPlaceholder')}
                        required
                        min={1000}
                        step={10000}
                        thousandSeparator=","
                        value={data.amount === '' ? '' : Number(data.amount)}
                        error={errors.amount}
                        onChange={(val) =>
                            onChange(
                                'amount',
                                val === '' || val === null ? '' : String(val),
                            )
                        }
                    />
                </SimpleGrid>

                <SimpleGrid cols={{ base: 1, sm: 2 }} spacing="md" style={{ alignItems: 'flex-start' }}>
                    <SelectField
                        label={t('donation.paymentMethod')}
                        data={paymentMethods}
                        value={data.payment_method || null}
                        error={errors.payment_method}
                        onChange={(value) =>
                            onChange('payment_method', value ?? 'cash')
                        }
                    />

                    <TextField
                        label={t('donation.paymentReference')}
                        placeholder={t('donation.paymentReferencePlaceholder')}
                        value={data.payment_reference}
                        error={errors.payment_reference}
                        onChange={(e) =>
                            onChange('payment_reference', e.currentTarget.value)
                        }
                    />
                </SimpleGrid>

                <TextAreaField
                    label={t('donation.dedicationNote')}
                    placeholder={t('donation.dedicationNotePlaceholder')}
                    rows={3}
                    value={data.dedication_note}
                    error={errors.dedication_note}
                    onChange={(e) =>
                        onChange('dedication_note', e.currentTarget.value)
                    }
                />
            </Stack>
        </SectionCard>
    );
}
