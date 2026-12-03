import { Grid, Select, Stack } from '@mantine/core';
import { useForm } from '@inertiajs/react';
import { useEffect } from 'react';
import type { SyntheticEvent } from 'react';

import type {
    TempleEvent,
    TempleEventCategoryOption,
} from '@/features/admin/temple-event/types';
import AppActions from '@/shared/ui/actions/AppActions';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface EventFormProps {
    item?: TempleEvent;
    categories: TempleEventCategoryOption[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}

interface EventFormData {
    event_category_id: string;
    title: string;
    slug: string;
    description: string;
    location: string;
    status: string;
    version?: number;
}

function getEventFormData(item?: TempleEvent): EventFormData {
    return {
        event_category_id: item?.event_category_id ? String(item.event_category_id) : '',
        title: item?.title ?? '',
        slug: item?.slug ?? '',
        description: item?.description ?? '',
        location: item?.location ?? '',
        status: item?.status ?? 'published',
        version: item?.version,
    };
}

export default function EventForm({
    item,
    categories,
    indexUrl,
    actionUrl,
    deleteUrl,
}: EventFormProps) {
    const form = useForm<EventFormData>(getEventFormData(item));
    const { setData, setDefaults } = form;

    useEffect(() => {
        if (!item) {
            return;
        }
        const latestData = getEventFormData(item);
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
                <SectionCard title="Thông tin sự kiện" padding="md">
                    <Stack gap="md">
                        <Grid>
                            <Grid.Col span={{ base: 12, md: 8 }}>
                                <TextField
                                    label="Tên sự kiện"
                                    placeholder="Nhập tên sự kiện..."
                                    required
                                    autoFocus
                                    value={form.data.title}
                                    error={form.errors.title}
                                    onChange={(e) => form.setData('title', e.currentTarget.value)}
                                />
                            </Grid.Col>
                            <Grid.Col span={{ base: 12, md: 4 }}>
                                <Select
                                    label="Danh mục sự kiện"
                                    placeholder="Chọn danh mục"
                                    data={categories.map((cat) => ({
                                        value: String(cat.id),
                                        label: cat.event_category_name,
                                    }))}
                                    value={form.data.event_category_id || null}
                                    error={form.errors.event_category_id}
                                    onChange={(val) => form.setData('event_category_id', val ?? '')}
                                    searchable
                                    clearable
                                />
                            </Grid.Col>
                            <Grid.Col span={{ base: 12, md: 6 }}>
                                <TextField
                                    label="Đường dẫn tĩnh (Slug)"
                                    placeholder="Để trống để tự động tạo"
                                    value={form.data.slug}
                                    error={form.errors.slug}
                                    onChange={(e) => form.setData('slug', e.currentTarget.value)}
                                />
                            </Grid.Col>
                            <Grid.Col span={{ base: 12, md: 6 }}>
                                <TextField
                                    label="Địa điểm"
                                    placeholder="Nhập địa điểm tổ chức..."
                                    value={form.data.location}
                                    error={form.errors.location}
                                    onChange={(e) => form.setData('location', e.currentTarget.value)}
                                />
                            </Grid.Col>
                            <Grid.Col span={{ base: 12, md: 6 }}>
                                <Select
                                    label="Trạng thái"
                                    data={[
                                        { value: 'published', label: 'Hiển thị' },
                                        { value: 'draft', label: 'Ẩn (Nháp)' },
                                    ]}
                                    value={form.data.status}
                                    error={form.errors.status}
                                    onChange={(val) => form.setData('status', val ?? 'published')}
                                />
                            </Grid.Col>
                            <Grid.Col span={12}>
                                <TextareaField
                                    label="Mô tả ngắn"
                                    placeholder="Nhập mô tả sự kiện..."
                                    value={form.data.description}
                                    error={form.errors.description}
                                    maxLength={2000}
                                    onChange={(e) => form.setData('description', e.currentTarget.value)}
                                />
                            </Grid.Col>
                        </Grid>
                    </Stack>
                </SectionCard>
                <AppActions
                    back={{ href: indexUrl }}
                    save={{ loading: form.processing }}
                    delete={
                        item && deleteUrl
                            ? { show: true, href: deleteUrl }
                            : false
                    }
                />
            </Stack>
        </form>
    );
}
