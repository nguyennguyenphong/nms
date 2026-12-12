import { Grid, Stack } from '@mantine/core';

import type {
    RetreatFormChange,
    RetreatFormData,
    RetreatFormProps,
} from '@/features/admin/retreat/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import TinyMCEEditor from '@/shared/ui/forms/TinyMCEEditor';
import SectionCard from '@/shared/ui/layout/SectionCard';
import SelectField from '@/shared/ui/forms/SelectField';

interface RetreatInformationSectionProps {
    value: RetreatFormData;
    errors: Partial<Record<keyof RetreatFormData, string>>;
    categories: RetreatFormProps['categories'];
    retreatStatuses: RetreatFormProps['retreatStatuses'];
    onChange: RetreatFormChange;
}

export default function RetreatInformationSection({
    value,
    errors,
    categories,
    retreatStatuses,
    onChange,
}: RetreatInformationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.retreatInformation')}
            description={t('cards.retreatInformationDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 8 }}>
                        <AppCombobox
                            required
                            autoFocus
                            label={t('input.labels.retreatCategory')}
                            placeholder={t('input.placeholders.retreatCategory')}
                            data={categories.map((category) => ({
                                value: String(category.id),
                                label: category.retreat_category_name,
                                disabled: !category.is_active,
                            }))}
                            value={value.retreat_category_id || null}
                            error={errors.retreat_category_id}
                            onChange={(nextValue) => onChange('retreat_category_id', nextValue ?? '')}
                            searchable
                            clearable
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <SelectField
                            required
                            label={t('input.labels.retreatStatus')}
                            placeholder={t('input.placeholders.retreatStatus')}
                            data={retreatStatuses}
                            value={value.status || null}
                            error={errors.status}
                            onChange={(nextValue) => onChange('status', nextValue ?? 'draft')}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextField
                            required
                            label={t('input.labels.retreatName')}
                            placeholder={t('input.placeholders.retreatName')}
                            minLength={3}
                            maxLength={255}
                            value={value.retreat_name}
                            error={errors.retreat_name}
                            onChange={(event) => onChange('retreat_name', event.currentTarget.value)}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextField
                            label={t('input.labels.slug')}
                            placeholder={t('input.placeholders.slug')}
                            maxLength={255}
                            value={value.slug}
                            error={errors.slug}
                            description={t('input.helptexts.slug')}
                            onChange={(event) => onChange('slug', event.currentTarget.value)}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextareaField
                            label={t('input.labels.description')}
                            placeholder={t('input.placeholders.description')}
                            value={value.description}
                            error={errors.description}
                            onChange={(event) => onChange('description', event.currentTarget.value)}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TinyMCEEditor
                            required
                            label={t('input.labels.content')}
                            value={value.content}
                            error={errors.content}
                            onChange={(html) => onChange('content', html)}
                            placeholder={t('input.placeholders.content')}
                            toolbar="full"
                            minHeight={450}
                            uploadContext="temple-retreats"
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
