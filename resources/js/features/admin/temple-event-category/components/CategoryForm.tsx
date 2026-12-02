import { Grid, Stack } from '@mantine/core';
import { Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';

import type { EventCategory, EventCategoryLabels } from '@/features/admin/temple-event-category/types';
import AppButton from '@/shared/ui/actions/AppButton';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface CategoryFormProps {
    item?: EventCategory;
    labels: EventCategoryLabels;
    indexUrl: string;
    actionUrl: string;
}

interface CategoryFormData {
    event_category_name: string;
    slug: string;
    description: string;
    is_active: boolean;
    display_order: string;
    version?: number;
}

export default function CategoryForm({
    item,
    labels,
    indexUrl,
    actionUrl,
}: CategoryFormProps) {
    const form = useForm<CategoryFormData>({
        event_category_name: item?.event_category_name ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        is_active: item?.is_active ?? true,
        display_order: item ? String(item.display_order) : '',
        version: item?.version,
    });

    function submit(event: FormEvent<HTMLFormElement>) {
        event.preventDefault();

        if (item) {
            form.put(actionUrl);

            return;
        }

        form.post(actionUrl);
    }

    return (
        <form onSubmit={submit}>
            <Stack gap="lg">
                <SectionCard
                    title={labels.form_section}
                    padding="lg"
                >
                    <Stack gap="md">
                        <Grid>
                            <Grid.Col span={{ base: 12, md: 8 }}>
                                <TextField
                                    label={labels.name}
                                    placeholder={labels.name_placeholder}
                                    required
                                    value={form.data.event_category_name}
                                    error={form.errors.event_category_name}
                                    onChange={(event) => form.setData('event_category_name', event.currentTarget.value)}
                                />
                            </Grid.Col>
                            <Grid.Col span={{ base: 12, md: 4 }}>
                                <TextField
                                    label={labels.display_order}
                                    placeholder={labels.display_order_placeholder}
                                    type="number"
                                    min={1}
                                    max={9998}
                                    value={form.data.display_order}
                                    error={form.errors.display_order}
                                    onChange={(event) => form.setData('display_order', event.currentTarget.value)}
                                />
                            </Grid.Col>
                            <Grid.Col span={12}>
                                <TextField
                                    label={labels.slug}
                                    placeholder={labels.slug_placeholder}
                                    value={form.data.slug}
                                    error={form.errors.slug}
                                    description={labels.slug_help}
                                    onChange={(event) => form.setData('slug', event.currentTarget.value)}
                                />
                            </Grid.Col>
                            <Grid.Col span={12}>
                                <TextareaField
                                    label={labels.description_label}
                                    placeholder={labels.description_placeholder}
                                    value={form.data.description}
                                    error={form.errors.description}
                                    maxLength={2000}
                                    onChange={(event) => form.setData('description', event.currentTarget.value)}
                                />
                            </Grid.Col>
                            <Grid.Col span={12}>
                                <SwitchField
                                    label={labels.active_label}
                                    description={labels.active_help}
                                    checked={form.data.is_active}
                                    onChange={(event) => form.setData('is_active', event.currentTarget.checked)}
                                />
                            </Grid.Col>
                        </Grid>
                        <div className="flex flex-wrap justify-end gap-3">
                            <Link
                                href={indexUrl}
                                className="inline-flex h-9 items-center rounded-md border border-slate-300 px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                            >
                                {labels.cancel}
                            </Link>
                            <AppButton
                                type="submit"
                                loading={form.processing}
                            >
                                {labels.save}
                            </AppButton>
                        </div>
                    </Stack>
                </SectionCard>
            </Stack>
        </form>
    );
}
