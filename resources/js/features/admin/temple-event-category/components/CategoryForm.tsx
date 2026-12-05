import { Grid, Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import type { CategoryFormProps } from '@/features/admin/temple-event-category/types';
import AppActions from '@/shared/ui/actions/AppActions';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import SectionCard from '@/shared/ui/layout/SectionCard';
import NumberField from '@/shared/ui/forms/NumberField';
import { useTranslation } from "@/shared/i18n";
import { useCategoryForm } from '@/features/admin/temple-event-category/hooks/useCategoryForm';

export default function CategoryForm({
    item,
    indexUrl,
    actionUrl,
    deleteUrl,
}: CategoryFormProps) {
    const { t } = useTranslation();
    const form = useCategoryForm(item);

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();

        if (item) {
            form.put(actionUrl);
            return;
        }

        form.post(actionUrl);
    }

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <SectionCard
                    title={t("cards.templeEventCategoryFormTitle")}
                    description={t("cards.templeEventCategoryFormDescription")}
                    padding="md"
                >
                    <Stack gap="md">
                        <Grid>
                            <Grid.Col span={{ base: 12, md: 8 }}>
                                <TextField
                                    label={t("input.labels.templeEventCategoryName")}
                                    placeholder={t("input.placeholders.templeEventCategoryName")}
                                    required
                                    autoFocus
                                    value={form.data.event_category_name}
                                    error={form.errors.event_category_name}
                                    onChange={(event) => form.setData('event_category_name', event.currentTarget.value)}
                                />
                            </Grid.Col>
                            <Grid.Col span={{ base: 12, md: 4 }}>
                                <NumberField
                                    label={t("input.labels.displayOrder")}
                                    placeholder={t("input.placeholders.displayOrder")}
                                    min={1}
                                    max={9998}
                                    value={form.data.display_order}
                                    error={form.errors.display_order}
                                    onChange={(value) => form.setData('display_order', value === '' ? '' : String(value))}
                                />
                            </Grid.Col>
                            <Grid.Col span={12}>
                                <TextField
                                    label={t("input.labels.slug")}
                                    placeholder={t("input.placeholders.slug")}
                                    value={form.data.slug}
                                    error={form.errors.slug}
                                    description={t("input.helptexts.slug")}
                                    onChange={(event) => form.setData('slug', event.currentTarget.value)}
                                />
                            </Grid.Col>
                            <Grid.Col span={12}>
                                <TextareaField
                                    label={t("input.labels.description")}
                                    placeholder={t("input.placeholders.description")}
                                    value={form.data.description}
                                    error={form.errors.description}
                                    maxLength={2000}
                                    onChange={(event) => form.setData('description', event.currentTarget.value)}
                                />
                            </Grid.Col>
                            <Grid.Col span={12}>
                                <SwitchField
                                    label={t("input.labels.active")}
                                    description={t("input.helptexts.active")}
                                    checked={form.data.is_active}
                                    onChange={(event) => form.setData('is_active', event.currentTarget.checked)}
                                />
                            </Grid.Col>
                        </Grid>
                    </Stack>
                </SectionCard>
                <AppActions
                    back={{ href: indexUrl, label: t("actions.backToList") }}
                    save={{ loading: form.processing, label: t("actions.save") }}
                    delete={
                        item && deleteUrl
                            ? { show: true, href: deleteUrl, label: t("actions.delete") }
                            : false
                    }
                    scrollTopLabel={t("actions.scrollToTop")}
                />
            </Stack>
        </form>
    );
}
