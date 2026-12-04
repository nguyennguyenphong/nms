import { Grid, Stack } from '@mantine/core';

import SectionCard from '@/shared/ui/layout/SectionCard';
import TextField from '@/shared/ui/forms/TextField';

import type { TempleEventFormData, TempleEventFormChange } from '@/features/admin/temple-event/components/TempleEventForm/types';

interface EventContactSectionProps {
    value: TempleEventFormData;
    errors: Partial<Record<keyof TempleEventFormData, string>>;
    onChange: TempleEventFormChange;
}

export default function EventContactSection({
    value,
    errors,
    onChange,
}: EventContactSectionProps) {
    return (
        <SectionCard
            title="Thông tin liên hệ Ban tổ chức"
            padding="md"
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <TextField
                            label="Người liên hệ"
                            placeholder="Nhập tên người liên hệ"
                            value={value.contact_person}
                            error={errors.contact_person}
                            onChange={(event) =>
                                onChange(
                                    'contact_person',
                                    event.currentTarget.value,
                                )
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <TextField
                            label="Số điện thoại"
                            placeholder="Nhập số điện thoại"
                            value={value.contact_phone}
                            error={errors.contact_phone}
                            onChange={(event) =>
                                onChange(
                                    'contact_phone',
                                    event.currentTarget.value,
                                )
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <TextField
                            label="Email"
                            placeholder="Nhập email"
                            value={value.contact_email}
                            error={errors.contact_email}
                            onChange={(event) =>
                                onChange(
                                    'contact_email',
                                    event.currentTarget.value,
                                )
                            }
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
