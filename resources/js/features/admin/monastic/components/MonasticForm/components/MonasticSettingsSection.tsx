import { Grid, Stack } from '@mantine/core';

import type {
    MonasticFormChange,
    MonasticFormData,
} from '@/features/admin/monastic/components/MonasticForm/types';
import { useTranslation } from '@/shared/i18n';
import DateField from '@/shared/ui/forms/DateField';
import NumberField from '@/shared/ui/forms/NumberField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface MonasticSettingsSectionProps {
    value: MonasticFormData;
    errors: Partial<Record<keyof MonasticFormData, string>>;
    onChange: MonasticFormChange;
}

export default function MonasticSettingsSection({
    value,
    errors,
    onChange,
}: MonasticSettingsSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.monasticSettings')}
            description={t('cards.monasticSettingsDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={12}>
                        <NumberField
                            required
                            label={t('monastic.displayOrder')}
                            min={1}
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
                            label={t('monastic.isCurrent')}
                            description={t('monastic.isCurrentDescription')}
                            checked={value.is_current}
                            error={errors.is_current}
                            onChange={(event) =>
                                onChange('is_current', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <SwitchField
                            label={t('monastic.isPublished')}
                            description={t('monastic.isPublishedDescription')}
                            checked={value.is_published}
                            error={errors.is_published}
                            onChange={(event) =>
                                onChange('is_published', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <SwitchField
                            label={t('monastic.isDeceased')}
                            description={t('monastic.isDeceasedDescription')}
                            checked={value.is_deceased}
                            error={errors.is_deceased}
                            onChange={(event) => {
                                const checked = event.currentTarget.checked;
                                onChange('is_deceased', checked);
                                if (!checked) {
                                    onChange('date_of_death', '');
                                }
                            }}
                        />
                    </Grid.Col>

                    {value.is_deceased && (
                        <Grid.Col span={12}>
                            <DateField
                                mode="year"
                                clearable
                                label={t('monastic.dateOfDeath')}
                                placeholder={t('monastic.dateOfDeathPlaceholder')}
                                value={value.date_of_death || null}
                                error={errors.date_of_death}
                                yearPickerProps={{
                                    maxDate: new Date(),
                                }}
                                onChange={(nextValue) =>
                                    onChange('date_of_death', nextValue ?? '')
                                }
                            />
                        </Grid.Col>
                    )}
                </Grid>
            </Stack>
        </SectionCard>
    );
}
