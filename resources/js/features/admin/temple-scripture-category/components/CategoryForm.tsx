import { Grid, Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import { useCategoryForm } from '@/features/admin/temple-scripture-category/hooks';
import type { CategoryFormProps } from '@/features/admin/temple-scripture-category/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import NumberField from '@/shared/ui/forms/NumberField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

export default function CategoryForm({
    item,
    parentCategories,
    indexUrl,
    actionUrl,
    deleteUrl,
}: CategoryFormProps) {
    const { t } = useTranslation();
    const form = useCategoryForm(item);

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();

        if (item) {
            form.put(actionUrl, {
                preserveScroll: true,
            });
            return;
        }

        form.post(actionUrl, {
            preserveScroll: true,
        });
    }

    return (
        <form onSubmit={submit} noValidate>
            <Stack gap="md">
                <SectionCard
                    title={t('cards.templeScriptureCategoryFormTitle')}
                    description={t('cards.templeScriptureCategoryFormDescription')}
                    padding="md"
                >
                    <Grid>
                        <Grid.Col span={{ base: 12, md: 8 }}>
                            <TextField
                                label={t('input.labels.templeScriptureCategoryName')}
                                placeholder={t('input.placeholders.templeScriptureCategoryName')}
                                required
                                autoFocus
                                minLength={2}
                                maxLength={255}
                                value={form.data.scripture_category_name}
                                error={form.errors.scripture_category_name}
                                onChange={(event) => {
                                    form.setData('scripture_category_name', event.currentTarget.value);
                                    if (form.errors.scripture_category_name) {
                                        form.clearErrors('scripture_category_name');
                                    }
                                }}
                            />
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <NumberField
                                label={t('input.labels.displayOrder')}
                                placeholder={t('input.placeholders.displayOrder')}
                                min={1}
                                max={9998}
                                value={form.data.display_order}
                                error={form.errors.display_order}
                                onChange={(value) => {
                                    form.setData('display_order', value === '' ? '' : String(value));
                                    if (form.errors.display_order) {
                                        form.clearErrors('display_order');
                                    }
                                }}
                            />
                        </Grid.Col>
                        <Grid.Col span={12}>
                            <AppCombobox
                                label={t('input.labels.parentCategory')}
                                placeholder={t('input.placeholders.parentCategory')}
                                description={t('templeScriptureCategory.parentCategoryHint')}
                                data={parentCategories.map((category) => {
                                    const indent = category.level > 1 ? `${'— '.repeat(category.level - 1)}` : '';
                                    const levelLabel = t('templeScriptureCategory.levelBadge', {
                                        level: category.level,
                                    });

                                    return {
                                        value: String(category.id),
                                        label: `${indent}${category.scripture_category_name} (${levelLabel})`,
                                        disabled: !category.is_active || !category.can_be_parent,
                                    };
                                })}
                                value={form.data.parent_id || null}
                                error={form.errors.parent_id}
                                onChange={(value) => {
                                    form.setData('parent_id', value ?? '');
                                    if (form.errors.parent_id) {
                                        form.clearErrors('parent_id');
                                    }
                                }}
                                searchable
                                clearable
                            />
                        </Grid.Col>
                        <Grid.Col span={12}>
                            <TextField
                                label={t('input.labels.slug')}
                                placeholder={t('input.placeholders.slug')}
                                maxLength={255}
                                value={form.data.slug}
                                error={form.errors.slug}
                                description={t('input.helptexts.slug')}
                                onChange={(event) => {
                                    form.setData('slug', event.currentTarget.value);
                                    if (form.errors.slug) {
                                        form.clearErrors('slug');
                                    }
                                }}
                            />
                        </Grid.Col>
                        <Grid.Col span={12}>
                            <TextareaField
                                label={t('input.labels.description')}
                                placeholder={t('input.placeholders.description')}
                                value={form.data.description}
                                error={form.errors.description}
                                maxLength={2000}
                                onChange={(event) => {
                                    form.setData('description', event.currentTarget.value);
                                    if (form.errors.description) {
                                        form.clearErrors('description');
                                    }
                                }}
                            />
                        </Grid.Col>
                        <Grid.Col span={12}>
                            <SwitchField
                                label={t('input.labels.active')}
                                description={t('input.helptexts.active')}
                                checked={form.data.is_active}
                                error={form.errors.is_active}
                                onChange={(event) => {
                                    form.setData('is_active', event.currentTarget.checked);
                                    if (form.errors.is_active) {
                                        form.clearErrors('is_active');
                                    }
                                }}
                            />
                        </Grid.Col>
                    </Grid>
                </SectionCard>
                <AppActions
                    back={{ href: indexUrl, label: t('actions.backToList') }}
                    save={{ loading: form.processing, label: t('actions.save') }}
                    delete={
                        item && deleteUrl
                            ? { show: true, href: deleteUrl, label: t('actions.delete') }
                            : false
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
