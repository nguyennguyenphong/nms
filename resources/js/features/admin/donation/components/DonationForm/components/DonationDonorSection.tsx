import { SimpleGrid, Stack } from '@mantine/core';

import type {
    BuddhistSelectOption,
    DonationFormData,
} from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface DonationDonorSectionProps {
    data: DonationFormData;
    errors: Partial<Record<keyof DonationFormData, string>>;
    buddhists: BuddhistSelectOption[];
    onChange: <K extends keyof DonationFormData>(
        key: K,
        value: DonationFormData[K],
    ) => void;
}

export default function DonationDonorSection({
    data,
    errors,
    buddhists,
    onChange,
}: DonationDonorSectionProps) {
    const { t } = useTranslation();

    const handleBuddhistChange = (value: string | null) => {
        const nextId = value ?? '';
        onChange('buddhist_id', nextId);

        if (!nextId) {
            return;
        }

        const matched = buddhists.find((b) => b.value === nextId);
        if (matched) {
            onChange('donor_name', matched.name);
            if (matched.phone) {
                onChange('donor_phone', matched.phone);
            }
            if (matched.email) {
                onChange('donor_email', matched.email);
            }
        }
    };

    return (
        <SectionCard
            title={t('donation.formDonorTitle')}
            description={t('donation.formDonorDescription')}
        >
            <Stack gap="md">
                <SimpleGrid cols={{ base: 1, sm: 2 }} spacing="md" style={{ alignItems: 'flex-start' }}>
                    <AppCombobox
                        label={t('donation.buddhist')}
                        placeholder={t('donation.buddhistPlaceholder')}
                        data={buddhists}
                        value={data.buddhist_id || null}
                        error={errors.buddhist_id}
                        onChange={handleBuddhistChange}
                        clearable
                        searchable
                    />

                    <TextField
                        label={t('donation.donorName')}
                        placeholder={t('donation.donorNamePlaceholder')}
                        required
                        value={data.donor_name}
                        error={errors.donor_name}
                        onChange={(e) => onChange('donor_name', e.currentTarget.value)}
                    />
                </SimpleGrid>

                <SimpleGrid cols={{ base: 1, sm: 2 }} spacing="md" style={{ alignItems: 'flex-start' }}>
                    <TextField
                        label={t('donation.donorPhone')}
                        placeholder={t('donation.donorPhonePlaceholder')}
                        value={data.donor_phone}
                        error={errors.donor_phone}
                        onChange={(e) => onChange('donor_phone', e.currentTarget.value)}
                    />

                    <TextField
                        label={t('donation.donorEmail')}
                        placeholder={t('donation.donorEmailPlaceholder')}
                        value={data.donor_email}
                        error={errors.donor_email}
                        onChange={(e) => onChange('donor_email', e.currentTarget.value)}
                    />
                </SimpleGrid>

                <SwitchField
                    label={t('donation.isAnonymous')}
                    description={t('donation.isAnonymousHint')}
                    checked={data.is_anonymous}
                    onChange={(e) => onChange('is_anonymous', e.currentTarget.checked)}
                />
            </Stack>
        </SectionCard>
    );
}
