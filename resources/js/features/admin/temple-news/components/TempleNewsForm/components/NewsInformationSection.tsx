import { Grid, Stack } from '@mantine/core';

import type {
    TempleNewsFormChange,
    TempleNewsFormData,
} from '@/features/admin/temple-news/components/TempleNewsForm/types';
import type { TempleNewsCategoryOption } from '@/features/admin/temple-news/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import TinyMCEEditor from '@/shared/ui/forms/TinyMCEEditor';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface NewsInformationSectionProps {
    value: TempleNewsFormData;
    errors: Partial<Record<keyof TempleNewsFormData, string>>;
    categories: TempleNewsCategoryOption[];
    onChange: TempleNewsFormChange;
}

export default function NewsInformationSection({
    value,
    errors,
    categories,
    onChange,
}: NewsInformationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.newsInformation')}
            description={t('cards.newsInformationDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={12}>
                        <AppCombobox
                            required
                            autoFocus
                            label={t('input.labels.templeNewsCategoryName')}
                            placeholder={t('input.placeholders.templeNewsCategoryName')}
                            data={categories.map((category) => ({
                                value: String(category.id),
                                label: category.news_category_name,
                                disabled: !category.is_active,
                            }))}
                            value={value.category_id || null}
                            error={errors.category_id}
                            onChange={(nextValue) => onChange('category_id', nextValue ?? '')}
                            searchable
                            clearable
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextField
                            label={t('input.labels.templeNewsTitle')}
                            placeholder={t('input.placeholders.templeNewsTitle')}
                            required
                            maxLength={500}
                            value={value.title}
                            error={errors.title}
                            onChange={(event) => onChange('title', event.currentTarget.value)}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextField
                            label={t('input.labels.slug')}
                            placeholder={t('input.placeholders.slug')}
                            description={t('input.helptexts.slug')}
                            maxLength={255}
                            value={value.slug}
                            error={errors.slug}
                            onChange={(event) => onChange('slug', event.currentTarget.value)}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextField
                            label={t('input.labels.videoUrl')}
                            placeholder={t('input.placeholders.videoUrl')}
                            maxLength={500}
                            value={value.video_url}
                            error={errors.video_url}
                            onChange={(event) => onChange('video_url', event.currentTarget.value)}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextareaField
                            label={t('input.labels.description')}
                            required
                            placeholder={t('input.placeholders.description')}
                            maxLength={2000}
                            value={value.summary}
                            error={errors.summary}
                            onChange={(event) => onChange('summary', event.currentTarget.value)}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TinyMCEEditor
                            label={t('input.labels.content')}
                            placeholder={t('input.placeholders.content')}
                            value={value.content}
                            onChange={(nextValue) => onChange('content', nextValue)}
                            error={errors.content}
                            toolbar="full"
                            minHeight={450}
                            required
                            uploadContext="temple-news"
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
