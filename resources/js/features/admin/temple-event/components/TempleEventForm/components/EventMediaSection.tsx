
import { Grid, Stack } from '@mantine/core';

import SectionCard from '@/shared/ui/layout/SectionCard';
import AppDropzone from '@/shared/ui/forms/AppDropzone';
import { APP_DROPZONE_PRESETS } from '@/shared/ui/forms/AppDropzone';

import type { TempleEventFormData, TempleEventFormChange } from '@/features/admin/temple-event/components/TempleEventForm/types';

interface EventMediaSectionProps {
    value: TempleEventFormData;
    onChange: TempleEventFormChange;
}

export default function EventMediaSection({
    value,
    onChange,
}: EventMediaSectionProps) {
    return (
        <SectionCard title="Hình ảnh" padding="md">
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <AppDropzone
                            value={value.thumbnail ? [value.thumbnail] : []}
                            onChange={(files) =>
                                onChange('thumbnail', files[0] ?? null)
                            }
                            accept={APP_DROPZONE_PRESETS.image.accept}
                            maxSize={5 * 1024 * 1024}
                            maxFiles={1}
                            maxTotalSize={5 * 1024 * 1024}
                            multiple={false}
                            label="Ảnh thumbnail"
                            description="Chỉ chấp nhận PNG, JPG, WEBP. Tối đa 5 MB."
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <AppDropzone
                            value={value.banner ? [value.banner] : []}
                            onChange={(files) =>
                                onChange('banner', files[0] ?? null)
                            }
                            accept={APP_DROPZONE_PRESETS.image.accept}
                            maxSize={5 * 1024 * 1024}
                            maxFiles={1}
                            maxTotalSize={5 * 1024 * 1024}
                            multiple={false}
                            label="Ảnh banner"
                            description="Chỉ chấp nhận PNG, JPG, WEBP. Tối đa 5 MB."
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
