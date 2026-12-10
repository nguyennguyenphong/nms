import { Grid } from '@mantine/core';

import type {
    ScriptureCategoryOption,
    ScriptureFormData,
} from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import TinyMCEEditor from '@/shared/ui/forms/TinyMCEEditor';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface ScriptureInformationSectionProps {
    data: ScriptureFormData;
    errors: Partial<Record<keyof ScriptureFormData, string>>;
    categories: ScriptureCategoryOption[];
    onChange: <K extends keyof ScriptureFormData>(field: K, value: ScriptureFormData[K]) => void;
    onClearError: (field: keyof ScriptureFormData) => void;
}

export default function ScriptureInformationSection({
    data,
    errors,
    categories,
    onChange,
    onClearError,
}: ScriptureInformationSectionProps) {
    const { t } = useTranslation();

    const handleFieldChange = <K extends keyof ScriptureFormData>(
        field: K,
        value: ScriptureFormData[K],
    ) => {
        onChange(field, value);
        if (errors[field]) {
            onClearError(field);
        }
    };

    return (
        <SectionCard
            title={t('templeScripture.formInfoTitle')}
            description={t('templeScripture.formInfoDescription')}
            padding="md"
        >
            <Grid>
                <Grid.Col span={12}>
                    <AppCombobox
                        label={t('templeScripture.category')}
                        placeholder={t('templeScripture.categoryPlaceholder')}
                        required
                        searchable
                        clearable
                        data={categories.map((category) => {
                            const indent = category.level > 1 ? `${'— '.repeat(category.level - 1)}` : '';
                            const levelLabel = t('templeScripture.levelBadge', {
                                level: category.level,
                            });

                            return {
                                value: String(category.id),
                                label: `${indent}${category.scripture_category_name} (${levelLabel})`,
                                disabled: !category.is_active,
                            };
                        })}
                        autoFocus
                        value={data.category_id || null}
                        error={errors.category_id}
                        onChange={(value) => handleFieldChange('category_id', value ?? '')}
                    />
                </Grid.Col>
                <Grid.Col span={12}>
                    <TextField
                        label={t('templeScripture.formTitleLabel')}
                        placeholder={t('templeScripture.formTitlePlaceholder')}
                        required
                        minLength={5}
                        maxLength={255}
                        value={data.title}
                        error={errors.title}
                        onChange={(event) => handleFieldChange('title', event.currentTarget.value)}
                    />
                </Grid.Col>
                <Grid.Col span={12}>
                    <TextField
                        label={t('input.labels.slug')}
                        placeholder={t('input.placeholders.slug')}
                        description={t('input.helptexts.slug')}
                        maxLength={255}
                        value={data.slug}
                        error={errors.slug}
                        onChange={(event) => handleFieldChange('slug', event.currentTarget.value)}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeScripture.author')}
                        placeholder={t('templeScripture.authorPlaceholder')}
                        maxLength={255}
                        value={data.author}
                        error={errors.author}
                        onChange={(event) => handleFieldChange('author', event.currentTarget.value)}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeScripture.translator')}
                        placeholder={t('templeScripture.translatorPlaceholder')}
                        maxLength={255}
                        value={data.translator}
                        error={errors.translator}
                        onChange={(event) => handleFieldChange('translator', event.currentTarget.value)}
                    />
                </Grid.Col>
                <Grid.Col span={12}>
                    <TextareaField
                        label={t('templeScripture.summary')}
                        placeholder={t('templeScripture.summaryPlaceholder')}
                        required
                        minLength={5}
                        minRows={3}
                        autosize
                        value={data.summary}
                        error={errors.summary}
                        onChange={(event) => handleFieldChange('summary', event.currentTarget.value)}
                    />
                </Grid.Col>
                <Grid.Col span={12}>
                    <TinyMCEEditor
                        label={t('templeScripture.content')}
                        placeholder={t('input.placeholders.content')}
                        value={data.content}
                        error={errors.content}
                        toolbar="full"
                        minHeight={450}
                        uploadContext="temple-scriptures"
                        onChange={(value) => handleFieldChange('content', value)}
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
