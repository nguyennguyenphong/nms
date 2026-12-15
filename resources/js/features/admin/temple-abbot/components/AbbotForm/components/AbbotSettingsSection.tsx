import { Grid, Stack } from '@mantine/core';

import type {
    AbbotFormChange,
    AbbotFormData,
} from '@/features/admin/temple-abbot/components/AbbotForm/types';
import { useTranslation } from '@/shared/i18n';
import NumberField from '@/shared/ui/forms/NumberField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface AbbotSettingsSectionProps {
    value: AbbotFormData;
    errors: Partial<Record<keyof AbbotFormData, string>>;
    onChange: AbbotFormChange;
}

export default function AbbotSettingsSection({
    value,
    errors,
    onChange,
}: AbbotSettingsSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.templeAbbotSettings')}
            description={t('cards.templeAbbotSettingsDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={12}>
                        <NumberField
                            label={t('templeAbbot.displayOrder')}
                            min={1}
                            max={9998}
                            allowDecimal={false}
                            value={value.display_order}
                            error={errors.display_order}
                            onChange={(nextValue) =>
                                onChange(
                                    'display_order',
                                    typeof nextValue === 'number' ? nextValue : '',
                                )
                            }
                        />
                    </Grid.Col>
                </Grid>

                <Grid>
                    <Grid.Col span={12}>
                        <SwitchField
                            label={t('templeAbbot.isCurrent')}
                            description={t('templeAbbot.isCurrentDescription')}
                            checked={value.is_current}
                            error={errors.is_current}
                            onChange={(event) =>
                                onChange('is_current', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <SwitchField
                            label={t('templeAbbot.isPublished')}
                            description={t('templeAbbot.isPublishedDescription')}
                            checked={value.is_published}
                            error={errors.is_published}
                            onChange={(event) =>
                                onChange('is_published', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <SwitchField
                            label={t('templeAbbot.status')}
                            description={t('templeAbbot.statusDescription')}
                            checked={value.status}
                            error={errors.status}
                            onChange={(event) =>
                                onChange('status', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
