import { Grid, Stack } from '@mantine/core';

import type {
    TempleNewsFormChange,
    TempleNewsFormData,
} from '@/features/admin/temple-news/components/TempleNewsForm/types';
import type { SelectOption } from '@/features/admin/temple-news/types';
import { useTranslation } from '@/shared/i18n';
import CheckboxField from '@/shared/ui/forms/CheckboxField';
import DateField from '@/shared/ui/forms/DateField/DateField';
import NumberField from '@/shared/ui/forms/NumberField';
import SelectField from '@/shared/ui/forms/SelectField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface NewsConfigurationSectionProps {
    value: TempleNewsFormData;
    errors: Partial<Record<keyof TempleNewsFormData, string>>;
    newsStatuses: SelectOption[];
    newsPriorities: SelectOption[];
    onChange: TempleNewsFormChange;
}

const FLAG_FIELDS: ReadonlyArray<{
    key:
        | 'is_public'
        | 'is_featured'
        | 'is_breaking'
        | 'is_repeated'
        | 'allow_comment'
        | 'allow_share'
        | 'allow_download'
        | 'allow_print';
    labelKey:
        | 'input.labels.isPublic'
        | 'input.labels.isFeatured'
        | 'input.labels.isBreaking'
        | 'input.labels.isRepeatedMonthly'
        | 'input.labels.allowComment'
        | 'input.labels.allowShare'
        | 'input.labels.allowDownload'
        | 'input.labels.allowPrint';
}> = [
    { key: 'is_public', labelKey: 'input.labels.isPublic' },
    { key: 'is_featured', labelKey: 'input.labels.isFeatured' },
    { key: 'is_breaking', labelKey: 'input.labels.isBreaking' },
    { key: 'is_repeated', labelKey: 'input.labels.isRepeatedMonthly' },
    { key: 'allow_comment', labelKey: 'input.labels.allowComment' },
    { key: 'allow_share', labelKey: 'input.labels.allowShare' },
    { key: 'allow_download', labelKey: 'input.labels.allowDownload' },
    { key: 'allow_print', labelKey: 'input.labels.allowPrint' },
];

export default function NewsConfigurationSection({
    value,
    errors,
    newsStatuses,
    newsPriorities,
    onChange,
}: NewsConfigurationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.configurationTempleNews')}
            description={t('cards.configurationTempleNewsDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            label={t('input.labels.newsStatus')}
                            required
                            placeholder={t('input.placeholders.newsStatus')}
                            data={newsStatuses}
                            value={value.status || null}
                            error={errors.status}
                            onChange={(nextValue) => onChange('status', nextValue ?? '')}
                            clearable
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            label={t('input.labels.priorityLevel')}
                            required
                            placeholder={t('input.placeholders.priorityLevel')}
                            data={newsPriorities}
                            value={value.priority_level || null}
                            error={errors.priority_level}
                            onChange={(nextValue) => onChange('priority_level', nextValue ?? '1')}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <DateField
                            mode="datetime"
                            label={t('input.labels.publishedAt')}
                            placeholder={t('input.placeholders.publishedAt')}
                            dateTimePickerProps={{ minDate: new Date() }}
                            value={value.published_at}
                            error={errors.published_at}
                            onChange={(nextValue) => onChange('published_at', nextValue ?? '')}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <NumberField
                            label={t('input.labels.sortOrder')}
                            placeholder={t('input.placeholders.sortOrder')}
                            min={1}
                            max={9998}
                            value={value.sort_order}
                            error={errors.sort_order}
                            onChange={(nextValue) =>
                                onChange('sort_order', nextValue === '' ? '' : String(nextValue))
                            }
                        />
                    </Grid.Col>

                    {FLAG_FIELDS.map(({ key, labelKey }) => (
                        <Grid.Col key={key} span={12}>
                            <CheckboxField
                                label={t(labelKey)}
                                checked={value[key]}
                                onChange={(event) => onChange(key, event.currentTarget.checked)}
                            />
                        </Grid.Col>
                    ))}
                </Grid>
            </Stack>
        </SectionCard>
    );
}
