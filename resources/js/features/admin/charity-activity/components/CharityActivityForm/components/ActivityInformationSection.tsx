import { Grid, Stack, TagsInput } from '@mantine/core';

import type {
    CharityActivityFormChange,
    CharityActivityFormData,
    CharityActivityFormProps,
} from '@/features/admin/charity-activity/components/CharityActivityForm/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import TinyMCEEditor from '@/shared/ui/forms/TinyMCEEditor';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface ActivityInformationSectionProps {
    value: CharityActivityFormData;
    errors: Partial<Record<keyof CharityActivityFormData, string>>;
    funds: CharityActivityFormProps['funds'];
    activityTypes: CharityActivityFormProps['activityTypes'];
    availableTags?: CharityActivityFormProps['availableTags'];
    onChange: CharityActivityFormChange;
}

export default function ActivityInformationSection({
    value,
    errors,
    funds,
    activityTypes,
    availableTags = [],
    onChange,
}: ActivityInformationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('charityActivity.sectionInformationTitle')}
            description={t('charityActivity.sectionInformationDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={12}>
                        <AppCombobox
                            label={t('charityActivity.fund')}
                            placeholder={t('charityActivity.fundPlaceholder')}
                            data={funds}
                            value={value.fund_id || null}
                            onChange={(val) => onChange('fund_id', val ?? '')}
                            error={errors.fund_id}
                            clearable
                            searchable
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextField
                            label={t('charityActivity.title')}
                            placeholder={t('charityActivity.titlePlaceholder')}
                            value={value.title}
                            onChange={(e) => onChange('title', e.target.value)}
                            error={errors.title}
                            required
                            autoFocus
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextField
                            label={t('input.labels.slug')}
                            placeholder={t('input.placeholders.slug')}
                            description={t('input.helptexts.slug')}
                            value={value.slug}
                            onChange={(e) => onChange('slug', e.currentTarget.value)}
                            error={errors.slug}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <AppCombobox
                            label={t('charityActivity.type')}
                            placeholder={t('charityActivity.typePlaceholder')}
                            data={activityTypes}
                            value={value.type || null}
                            onChange={(val) => onChange('type', val ?? '')}
                            error={errors.type}
                            searchable
                            clearable
                            required
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TagsInput
                            label={t('charityActivity.tags')}
                            placeholder={t('charityActivity.tagsPlaceholder')}
                            description={t('charityActivity.tagsHelpText')}
                            data={availableTags.map((tag) => tag.name)}
                            value={value.tags}
                            onChange={(tags) => onChange('tags', tags)}
                            error={errors.tags}
                            splitChars={[',']}
                            required
                            clearable
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextareaField
                            label={t('input.labels.description')}
                            placeholder={t('input.placeholders.description')}
                            value={value.description}
                            onChange={(e) => onChange('description', e.currentTarget.value)}
                            error={errors.description}
                            maxLength={2000}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TinyMCEEditor
                            label={t('input.labels.content')}
                            placeholder={t('input.placeholders.content')}
                            value={value.content}
                            onChange={(content) => onChange('content', content)}
                            error={errors.content}
                            toolbar="full"
                            minHeight={450}
                            uploadContext="charity-activities"
                            required
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
