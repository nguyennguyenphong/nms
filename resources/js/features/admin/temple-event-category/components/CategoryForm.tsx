import { Grid, Stack } from '@mantine/core';
import { useForm } from '@inertiajs/react';
import { useEffect } from 'react';
import type { SyntheticEvent } from 'react';

import type { EventCategory, EventCategoryLabels } from '@/features/admin/temple-event-category/types';
import AppActions from '@/shared/ui/actions/AppActions';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import SectionCard from '@/shared/ui/layout/SectionCard';
import NumberField from '@/shared/ui/forms/NumberField';

interface CategoryFormProps {
    item?: EventCategory;
    labels: EventCategoryLabels;
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}

interface CategoryFormData {
    event_category_name: string;
    slug: string;
    description: string;
    is_active: boolean;
    display_order: string;
    version?: number;
}

function getCategoryFormData(item?: EventCategory): CategoryFormData {
    return {
        event_category_name: item?.event_category_name ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        is_active: item?.is_active ?? true,
        display_order: item ? String(item.display_order) : '',
        version: item?.version,
    };
}

export default function CategoryForm({
    item,
    labels,
    indexUrl,
    actionUrl,
    deleteUrl,
}: CategoryFormProps) {
    const form = useForm<CategoryFormData>(getCategoryFormData(item));
    const { setData, setDefaults } = form;

    useEffect(() => {
        if (!item) {
            return;
        }

        const latestData = getCategoryFormData(item);

        setData(latestData);
        setDefaults(latestData);
    }, [item?.version, setData, setDefaults]);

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
                    title={labels.form_section}
                    padding="md"
                >
                    <Stack gap="md">
                        <Grid>
                            <Grid.Col span={{ base: 12, md: 8 }}>
                                <TextField
                                    label={labels.name}
                                    placeholder={labels.name_placeholder}
                                    required
                                    autoFocus
                                    value={form.data.event_category_name}
                                    error={form.errors.event_category_name}
                                    onChange={(event) => form.setData('event_category_name', event.currentTarget.value)}
                                />
                            </Grid.Col>
                            <Grid.Col span={{ base: 12, md: 4 }}>
                                <NumberField
                                    label={labels.display_order}
                                    placeholder={labels.display_order_placeholder}
                                    min={1}
                                    max={9998}
                                    value={form.data.display_order}
                                    error={form.errors.display_order}
                                    onChange={(value) => form.setData('display_order', value === '' ? '' : String(value))}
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
                    </Stack>
                </SectionCard>
                <AppActions
                    back={{ href: indexUrl, label: labels.back_to_list }}
                    save={{ loading: form.processing, label: labels.save }}
                    delete={
                        item && deleteUrl
                            ? { show: true, href: deleteUrl, label: labels.delete }
                            : false
                    }
                    scrollTopLabel={labels.scroll_to_top}
                />
            </Stack>
        </form>
    );
}
