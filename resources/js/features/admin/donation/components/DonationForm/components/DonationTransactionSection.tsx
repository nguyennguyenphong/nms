import { NumberInput, SimpleGrid, Stack } from '@mantine/core';

import type {
    DonationFormData,
    DonationFundOption,
    SelectOption,
} from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface DonationTransactionSectionProps {
    data: DonationFormData;
    errors: Partial<Record<keyof DonationFormData, string>>;
    funds: DonationFundOption[];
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
    const isNonMonetary =
        data.payment_method === 'in_kind' || data.payment_method === 'other';

    return (
        <SectionCard
            title={t('donation.formTransactionTitle')}
            description={t('donation.formTransactionDescription')}
        >
            <Stack gap="md">
                <SimpleGrid cols={{ base: 1, sm: 2 }} spacing="md" style={{ alignItems: 'flex-start' }}>
                    <AppCombobox
                        label={t('donation.fund')}
                        placeholder={t('donation.fundPlaceholder')}
                        required
                        data={funds.map((fund) => ({
                            value: String(fund.id),
                            label: fund.fund_name,
                            disabled: !fund.is_active,
                        }))}
                        value={data.fund_id || null}
                        error={errors.fund_id}
                        onChange={(value) => onChange('fund_id', value ?? '')}
                        searchable
                        clearable
                    />

                    <AppCombobox
                        label={t('donation.paymentMethod')}
                        data={paymentMethods}
                        value={data.payment_method || null}
                        error={errors.payment_method}
                        onChange={(value) =>
                            onChange('payment_method', value ?? 'cash')
                        }
                        searchable
                    />
                </SimpleGrid>

                <SimpleGrid cols={{ base: 1, sm: 2 }} spacing="md" style={{ alignItems: 'flex-start' }}>
                    <NumberInput
                        label={
                            isNonMonetary
                                ? t('donation.estimatedValue')
                                : t('donation.amount')
                        }
                        placeholder={
                            isNonMonetary
                                ? t('donation.estimatedValuePlaceholder')
                                : t('donation.amountPlaceholder')
                        }
                        required={!isNonMonetary}
                        min={isNonMonetary ? 0 : 1000}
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

                    <TextField
                        label={
                            isNonMonetary
                                ? t('donation.inKindItem')
                                : t('donation.paymentReference')
                        }
                        placeholder={
                            isNonMonetary
                                ? t('donation.inKindItemPlaceholder')
                                : t('donation.paymentReferencePlaceholder')
                        }
                        required={isNonMonetary && Number(data.amount || 0) <= 0}
                        value={data.payment_reference}
                        error={errors.payment_reference}
                        onChange={(e) =>
                            onChange('payment_reference', e.currentTarget.value)
                        }
                    />
                </SimpleGrid>

                <TextareaField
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
