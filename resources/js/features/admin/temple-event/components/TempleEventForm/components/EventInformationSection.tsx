import { Grid, Stack } from '@mantine/core';

import SectionCard from '@/shared/ui/layout/SectionCard';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TipTapRichEditor from '@/shared/ui/forms/TipTapRichEditor';

import type { TempleEventFormChange, TempleEventFormData, TempleEventFormProps } from '@/features/admin/temple-event/components/TempleEventForm/types';

interface EventInformationSectionProps {
    value: TempleEventFormData;
    errors: Partial<Record<keyof TempleEventFormData, string>>;
    categories: TempleEventFormProps['categories'];
    eventTypes: TempleEventFormProps['eventTypes'];
    onChange: TempleEventFormChange;
}

export default function EventInformationSection({
    value,
    errors,
    categories,
    eventTypes,
    onChange,
}: EventInformationSectionProps) {
    const handleUploadFile = async (
        file: File,
        kind: string,
    ): Promise<string> => {
        const formData = new FormData();

        formData.append('file', file);
        formData.append('type', kind);

        const response = await fetch('/api/media/upload', {
            method: 'POST',
            body: formData,
        });

        if (!response.ok) {
            throw new Error('Tải tệp lên thất bại');
        }

        const data: { url: string } = await response.json();

        return data.url;
    };

    return (
        <SectionCard title="Thông tin sự kiện" padding="md">
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={12}>
                        <AppCombobox
                            required
                            autoFocus
                            label="Danh mục sự kiện"
                            placeholder="Chọn danh mục"
                            data={categories.map((category) => ({
                                value: String(category.id),
                                label: category.event_category_name,
                            }))}
                            value={value.event_category_id || null}
                            error={errors.event_category_id}
                            onChange={(nextValue) =>
                                onChange(
                                    'event_category_id',
                                    nextValue ?? '',
                                )
                            }
                            searchable
                            clearable
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextField
                            label="Tên sự kiện"
                            placeholder="Nhập tên sự kiện"
                            required
                            value={value.title}
                            error={errors.title}
                            onChange={(event) =>
                                onChange('title', event.currentTarget.value)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextField
                            label="Đường dẫn tĩnh (Slug)"
                            placeholder="Để trống để tự động tạo"
                            value={value.slug}
                            error={errors.slug}
                            onChange={(event) =>
                                onChange('slug', event.currentTarget.value)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <AppCombobox
                            required
                            label="Loại sự kiện"
                            placeholder="Chọn loại sự kiện"
                            data={eventTypes}
                            value={value.event_type || null}
                            error={errors.event_type}
                            onChange={(nextValue) =>
                                onChange('event_type', nextValue ?? '')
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
                            value={value.description}
                            error={errors.description}
                            maxLength={2000}
                            onChange={(event) =>
                                onChange(
                                    'description',
                                    event.currentTarget.value,
                                )
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TipTapRichEditor
                            label="Nội dung bài viết"
                            placeholder="Nhập nội dung bài viết"
                            value={value.content}
                            onChange={(nextValue) =>
                                onChange('content', nextValue)
                            }
                            error={errors.content}
                            toolbar="full"
                            minHeight={450}
                            required
                            showFooter
                            showWordCount
                            showCharacterCount
                            onUploadFile={handleUploadFile}
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
