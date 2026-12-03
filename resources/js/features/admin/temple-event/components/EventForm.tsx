import { Grid, Stack } from '@mantine/core';
import { useForm } from '@inertiajs/react';
import { useEffect } from 'react';
import type { SyntheticEvent } from 'react';

import type {
    EventTypeOption,
    TempleEvent,
    TempleEventCategoryOption,
} from '@/features/admin/temple-event/types';
import AppActions from '@/shared/ui/actions/AppActions';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import SectionCard from '@/shared/ui/layout/SectionCard';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import TipTapRichEditor from '@/shared/ui/forms/TipTapRichEditor/TipTapRichEditor';

interface EventFormProps {
    item?: TempleEvent;
    categories: TempleEventCategoryOption[];
    eventTypes: EventTypeOption[];
    indexUrl: string;
    actionUrl: string;
    deleteUrl?: string;
}

interface EventFormData {
    event_category_id: string;
    title: string;
    slug: string;
    event_type: string;
    description: string;
    content: string;
    location: string;
    status: string;
    version?: number;
}

function getEventFormData(item?: TempleEvent): EventFormData {
    return {
        event_category_id: item?.event_category_id ? String(item.event_category_id) : '',
        title: item?.title ?? '',
        slug: item?.slug ?? '',
        event_type: item?.event_type ?? '',
        description: item?.description ?? '',
        content: item?.content ?? '',
        location: item?.location ?? '',
        status: item?.status ?? 'published',
        version: item?.version,
    };
}

export default function EventForm({
    item,
    categories,
    eventTypes,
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

    console.log("eventTypes", eventTypes);

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <SectionCard title="Thông tin sự kiện" padding="md">
                    <Stack gap="md">
                        <Grid>
                            <Grid.Col span={12}>
                                <AppCombobox
                                    required
                                    autoFocus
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
                            <Grid.Col span={12}>
                                <TextField
                                    label="Tên sự kiện"
                                    placeholder="Nhập tên sự kiện"
                                    required
                                    value={form.data.title}
                                    error={form.errors.title}
                                    onChange={(e) => form.setData('title', e.currentTarget.value)}
                                />
                            </Grid.Col>
                            <Grid.Col span={12}>
                                <TextField
                                    label="Đường dẫn tĩnh (Slug)"
                                    placeholder="Để trống để tự động tạo"
                                    value={form.data.slug}
                                    error={form.errors.slug}
                                    onChange={(e) => form.setData('slug', e.currentTarget.value)}
                                />
                            </Grid.Col>
                            <Grid.Col span={12}>
                                <AppCombobox
                                    required
                                    label="Loại sự kiện"
                                    placeholder="Chọn loại sự kiện"
                                    data={eventTypes}
                                    value={form.data.event_type || null}
                                    error={form.errors.event_type}
                                    onChange={(value) =>
                                        form.setData(
                                            'event_type',
                                            value ?? '',
                                        )
                                    }
                                    searchable
                                    clearable
                                />
                            </Grid.Col>
                            <Grid.Col span={12}>
                                <TextareaField
                                    label="Mô tả ngắn"
                                    required
                                    placeholder="Nhập mô tả sự kiện"
                                    value={form.data.description}
                                    error={form.errors.description}
                                    maxLength={2000}
                                    onChange={(e) => form.setData('description', e.currentTarget.value)}
                                />
                            </Grid.Col>

                            <TipTapRichEditor
                                label="Nội dung bài viết"
                                description="Soạn thảo nội dung tin tức và hoạt động Phật sự"
                                placeholder="Nhập nội dung bài viết"
                                value={form.data.content}
                                onChange={(value) => form.setData('content', value)}
                                error={form.errors.content}
                                toolbar="full"
                                minHeight={450}
                                showFooter
                                showWordCount
                                showCharacterCount
                                onUploadFile={async (file, kind) => {
                                    const formData = new FormData();
                                    formData.append('file', file);
                                    formData.append('type', kind);
                                    const res = await fetch('/api/media/upload', {
                                        method: 'POST',
                                        body: formData,
                                    });
                                    if (!res.ok) throw new Error('Tải tệp lên thất bại');
                                    const data = await res.json();
                                    return data.url as string;
                                }}
                            />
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
