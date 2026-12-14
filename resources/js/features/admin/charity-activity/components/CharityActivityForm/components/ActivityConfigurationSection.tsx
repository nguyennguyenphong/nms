import { Grid, Stack } from '@mantine/core';

import type {
    CharityActivityFormChange,
    CharityActivityFormData,
    CharityActivityFormProps,
} from '@/features/admin/charity-activity/components/CharityActivityForm/types';
import { useTranslation } from '@/shared/i18n';
import CheckboxField from '@/shared/ui/forms/CheckboxField';
import SelectField from '@/shared/ui/forms/SelectField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface ActivityConfigurationSectionProps {
    value: CharityActivityFormData;
    errors: Partial<Record<keyof CharityActivityFormData, string>>;
    activityStatuses: CharityActivityFormProps['activityStatuses'];
    onChange: CharityActivityFormChange;
}

export default function ActivityConfigurationSection({
    value,
    errors,
    activityStatuses,
    onChange,
}: ActivityConfigurationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('charityActivity.sectionConfigurationTitle')}
            description={t('charityActivity.sectionConfigurationDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={12}>
                        <SelectField
                            label={t('charityActivity.status')}
                            placeholder={t('charityActivity.statusPlaceholder')}
                            data={activityStatuses}
                            value={value.status || null}
                            onChange={(val) => onChange('status', val ?? '')}
                            error={errors.status}
                            clearable
                            required
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t('input.labels.isPublic')}
                            checked={value.is_public}
                            onChange={(e) => onChange('is_public', e.currentTarget.checked)}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t('input.labels.isFeatured')}
                            checked={value.is_featured}
                            onChange={(e) => onChange('is_featured', e.currentTarget.checked)}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t('input.labels.isBreaking')}
                            checked={value.is_breaking}
                            onChange={(e) => onChange('is_breaking', e.currentTarget.checked)}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t('input.labels.isRepeatedMonthly')}
                            checked={value.is_repeated}
                            onChange={(e) => onChange('is_repeated', e.currentTarget.checked)}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t('input.labels.allowComment')}
                            checked={value.allow_comment}
                            onChange={(e) => onChange('allow_comment', e.currentTarget.checked)}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t('input.labels.allowShare')}
                            checked={value.allow_share}
                            onChange={(e) => onChange('allow_share', e.currentTarget.checked)}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t('input.labels.allowDownload')}
                            checked={value.allow_download}
                            onChange={(e) => onChange('allow_download', e.currentTarget.checked)}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t('input.labels.allowPrint')}
                            checked={value.allow_print}
                            onChange={(e) => onChange('allow_print', e.currentTarget.checked)}
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
