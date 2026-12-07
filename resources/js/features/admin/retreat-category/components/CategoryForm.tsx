import { Grid, Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import { useCategoryForm } from '@/features/admin/retreat-category/hooks';
import type { RetreatCategoryFormProps } from '@/features/admin/retreat-category/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';
import NumberField from '@/shared/ui/forms/NumberField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

export default function CategoryForm({
    item,
    indexUrl,
    actionUrl,
    deleteUrl,
}: RetreatCategoryFormProps) {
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
                    title={t('retreatCategory.formTitle')}
                    description={t('retreatCategory.formDescription')}
                    padding="md"
                >
                    <Grid>
                        <Grid.Col span={{ base: 12, md: 8 }}>
                            <TextField
                                label={t('retreatCategory.retreatCategoryName')}
                                placeholder={t('retreatCategory.namePlaceholder')}
                                required
                                autoFocus
                                minLength={5}
                                maxLength={255}
                                value={form.data.retreat_category_name}
                                error={form.errors.retreat_category_name}
                                onChange={(event) => {
                                    form.setData('retreat_category_name', event.currentTarget.value);
                                    if (form.errors.retreat_category_name) {
                                        form.clearErrors('retreat_category_name');
                                    }
                                }}
                            />
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <NumberField
                                label={t('retreatCategory.displayOrder')}
                                placeholder={t('retreatCategory.displayOrderPlaceholder')}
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
                            <TextField
                                label={t('retreatCategory.slug')}
                                placeholder={t('retreatCategory.slugPlaceholder')}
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
                    back={{ href: indexUrl, label: t('actions.back') }}
                    save={{
                        label: item ? t('actions.update') : t('actions.create'),
                        loading: form.processing,
                        disabled: form.processing,
                    }}
                    delete={
                        item && deleteUrl
                            ? {
                                show: true,
                                href: deleteUrl,
                                label: t('actions.delete'),
                            }
                            : undefined
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
