import { Grid, Stack } from '@mantine/core';

import type {
    TempleGalleryFormChange,
    TempleGalleryFormData,
} from '@/features/admin/temple-gallery/components/TempleGalleryForm/types';
import type { PublicationStatusOption } from '@/features/admin/temple-gallery/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import NumberField from '@/shared/ui/forms/NumberField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface GalleryConfigurationSectionProps {
    value: TempleGalleryFormData;
    errors: Partial<Record<keyof TempleGalleryFormData, string>>;
    publicationStatuses: PublicationStatusOption[];
    onChange: TempleGalleryFormChange;
    clearError: (key: keyof TempleGalleryFormData) => void;
}

export default function GalleryConfigurationSection({
    value,
    errors,
    publicationStatuses,
    onChange,
    clearError,
}: GalleryConfigurationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.galleryConfiguration')}
            description={t('cards.galleryConfigurationDescription')}
            padding="md"
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <AppCombobox
                            label={t('input.labels.publicationStatus')}
                            placeholder={t('input.placeholders.publicationStatus')}
                            required
                            data={publicationStatuses}
                            value={value.status || null}
                            error={errors.status}
                            onChange={(nextValue) => {
                                onChange('status', nextValue ?? 'published');
                                clearError('status');
                            }}
                        />
                    </Grid.Col>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <NumberField
                            label={t('input.labels.displayOrder')}
                            placeholder={t('input.placeholders.displayOrder')}
                            min={1}
                            max={9998}
                            value={value.display_order}
                            error={errors.display_order}
                            onChange={(nextValue) => {
                                onChange(
                                    'display_order',
                                    nextValue === '' ? '' : String(nextValue),
                                );
                                clearError('display_order');
                            }}
                        />
                    </Grid.Col>
                    <Grid.Col span={12}>
                        <SwitchField
                            label={t('input.labels.isFeatured')}
                            checked={value.is_featured}
                            error={errors.is_featured}
                            onChange={(event) => {
                                onChange('is_featured', event.currentTarget.checked);
                            }}
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
