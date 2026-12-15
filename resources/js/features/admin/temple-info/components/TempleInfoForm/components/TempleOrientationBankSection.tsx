import { Grid } from '@mantine/core';

import type {
    TempleInfoFormChange,
    TempleInfoFormData,
} from '@/features/admin/temple-info/components/TempleInfoForm/types';
import { useTranslation } from '@/shared/i18n';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface TempleOrientationBankSectionProps {
    value: TempleInfoFormData;
    errors: Partial<Record<keyof TempleInfoFormData, string>>;
    onChange: TempleInfoFormChange;
}

export default function TempleOrientationBankSection({
    value,
    errors,
    onChange,
}: TempleOrientationBankSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.templeOrientationBank')}
            description={t('cards.templeOrientationBankDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeInfo.futureDirectionTitle')}
                        placeholder={t('templeInfo.futureDirectionTitlePlaceholder')}
                        maxLength={255}
                        value={value.future_direction_title}
                        error={errors.future_direction_title}
                        onChange={(event) =>
                            onChange('future_direction_title', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeInfo.orientationSlogan')}
                        placeholder={t('templeInfo.orientationSloganPlaceholder')}
                        maxLength={255}
                        value={value.orientation_slogan}
                        error={errors.orientation_slogan}
                        onChange={(event) =>
                            onChange('orientation_slogan', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={12}>
                    <TextareaField
                        label={t('templeInfo.orientationContent')}
                        placeholder={t('templeInfo.orientationContentPlaceholder')}
                        rows={3}
                        value={value.orientation_content}
                        error={errors.orientation_content}
                        onChange={(event) =>
                            onChange('orientation_content', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeInfo.bankName')}
                        placeholder={t('templeInfo.bankNamePlaceholder')}
                        maxLength={255}
                        value={value.bank_name}
                        error={errors.bank_name}
                        onChange={(event) => onChange('bank_name', event.currentTarget.value)}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeInfo.bankAccountNumber')}
                        placeholder={t('templeInfo.bankAccountNumberPlaceholder')}
                        maxLength={50}
                        value={value.bank_account_number}
                        error={errors.bank_account_number}
                        onChange={(event) =>
                            onChange('bank_account_number', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeInfo.bankAccountName')}
                        placeholder={t('templeInfo.bankAccountNamePlaceholder')}
                        maxLength={255}
                        value={value.bank_account_name}
                        error={errors.bank_account_name}
                        onChange={(event) =>
                            onChange('bank_account_name', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeInfo.taxCode')}
                        placeholder={t('templeInfo.taxCodePlaceholder')}
                        maxLength={50}
                        value={value.tax_code}
                        error={errors.tax_code}
                        onChange={(event) => onChange('tax_code', event.currentTarget.value)}
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
