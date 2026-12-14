import { Grid } from '@mantine/core';
import type { InertiaFormProps } from '@inertiajs/react';

import type { DharmaVoiceFormData } from '@/features/admin/dharma-voice/components/DharmaVoiceForm/types';
import type { SelectOption } from '@/features/admin/dharma-voice/types';
import { useTranslation } from '@/shared/i18n';
import NumberField from '@/shared/ui/forms/NumberField';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface DharmaVoiceConfigSectionProps {
    form: InertiaFormProps<DharmaVoiceFormData>;
    statuses: SelectOption[];
}

export default function DharmaVoiceConfigSection({
    form,
    statuses,
}: DharmaVoiceConfigSectionProps) {
    const { t } = useTranslation();

    const showDuration = form.data.type !== 'text';

    return (
        <SectionCard
            title={t('cards.dharmaVoiceConfig')}
            description={t('cards.dharmaVoiceConfigDescription')}
            padding="md"
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: showDuration ? 6 : 12 }}>
                    <SelectField
                        label={t('input.labels.dharmaVoiceStatus')}
                        placeholder={t('input.placeholders.dharmaVoiceStatus')}
                        required
                        data={statuses}
                        value={form.data.status}
                        error={form.errors.status}
                        onChange={(value) => {
                            form.setData('status', value ?? 'published');
                            if (form.errors.status) {
                                form.clearErrors('status');
                            }
                        }}
                    />
                </Grid.Col>
                {showDuration && (
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <NumberField
                            label={t('input.labels.duration')}
                            placeholder={t('input.placeholders.duration')}
                            min={0}
                            value={form.data.duration}
                            error={form.errors.duration}
                            onChange={(value) => {
                                form.setData('duration', value === '' ? '' : String(value));
                                if (form.errors.duration) {
                                    form.clearErrors('duration');
                                }
                            }}
                        />
                    </Grid.Col>
                )}
                <Grid.Col span={12}>
                    <SwitchField
                        label={t('input.labels.isFeatured')}
                        checked={form.data.is_featured}
                        onChange={(event) => {
                            form.setData('is_featured', event.currentTarget.checked);
                        }}
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
