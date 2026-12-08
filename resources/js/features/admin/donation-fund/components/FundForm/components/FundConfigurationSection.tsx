import type { FundFormData } from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n';
import SwitchField from '@/shared/ui/forms/SwitchField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface FundConfigurationSectionProps {
    data: FundFormData;
    onChange: <K extends keyof FundFormData>(field: K, value: FundFormData[K]) => void;
}

export default function FundConfigurationSection({
    data,
    onChange,
}: FundConfigurationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.donationFundSettingsTitle')}
            description={t('cards.donationFundSettingsDescription')}
            padding="md"
        >
            <SwitchField
                label={t('input.labels.active')}
                description={t('input.helptexts.active')}
                checked={data.is_active}
                onChange={(event) => onChange('is_active', event.currentTarget.checked)}
            />
        </SectionCard>
    );
}
