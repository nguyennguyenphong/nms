import { SimpleGrid, Stack } from '@mantine/core';

import type {
    DonationFormData,
    SelectOption,
} from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface DonationAssociationSectionProps {
    data: DonationFormData;
    errors: Partial<Record<keyof DonationFormData, string>>;
    events: SelectOption[];
    charityActivities: SelectOption[];
    statuses: SelectOption[];
    onChange: <K extends keyof DonationFormData>(
        key: K,
        value: DonationFormData[K],
    ) => void;
}

export default function DonationAssociationSection({
    data,
    errors,
    events,
    charityActivities,
    statuses,
    onChange,
}: DonationAssociationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('donation.formAssociationTitle')}
            description={t('donation.formAssociationDescription')}
        >
            <Stack gap="md">
                <SimpleGrid cols={{ base: 1, sm: 2 }} spacing="md" style={{ alignItems: 'flex-start' }}>
                    <AppCombobox
                        label={t('donation.relatedEvent')}
                        placeholder={t('donation.relatedEventPlaceholder')}
                        data={events}
                        value={data.related_event_id || null}
                        error={errors.related_event_id}
                        onChange={(value) =>
                            onChange('related_event_id', value ?? '')
                        }
                        clearable
                        searchable
                    />

                    <AppCombobox
                        label={t('donation.charityActivity')}
                        placeholder={t('donation.charityActivityPlaceholder')}
                        data={charityActivities}
                        value={data.charity_activity_id || null}
                        error={errors.charity_activity_id}
                        onChange={(value) =>
                            onChange('charity_activity_id', value ?? '')
                        }
                        clearable
                        searchable
                    />
                </SimpleGrid>

                <SimpleGrid cols={{ base: 1, sm: 2 }} spacing="md" style={{ alignItems: 'flex-start' }}>
                    <AppCombobox
                        label={t('donation.status')}
                        data={statuses}
                        value={data.status || null}
                        error={errors.status}
                        onChange={(value) => onChange('status', value ?? 'pending')}
                        searchable
                    />

                    <TextField
                        label={t('donation.receiptUrl')}
                        placeholder={t('donation.receiptUrlPlaceholder')}
                        value={data.receipt_url}
                        error={errors.receipt_url}
                        onChange={(e) =>
                            onChange('receipt_url', e.currentTarget.value)
                        }
                    />
                </SimpleGrid>

                <SwitchField
                    label={t('donation.receiptIssued')}
                    description={t('donation.receiptIssuedHint')}
                    checked={data.receipt_issued}
                    onChange={(e) =>
                        onChange('receipt_issued', e.currentTarget.checked)
                    }
                />
            </Stack>
        </SectionCard>
    );
}
