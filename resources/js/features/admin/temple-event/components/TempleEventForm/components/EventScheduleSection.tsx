import { Grid, Stack } from '@mantine/core';

import SectionCard from '@/shared/ui/layout/SectionCard';
import DateField from '@/shared/ui/forms/DateField/DateField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import NumberField from '@/shared/ui/forms/NumberField';

import type { TempleEventFormData, TempleEventFormChange } from '@/features/admin/temple-event/components/TempleEventForm/types';

interface EventScheduleSectionProps {
    value: TempleEventFormData;
    errors: Partial<Record<keyof TempleEventFormData, string>>;
    onChange: TempleEventFormChange;
}

export default function EventScheduleSection({
    value,
    errors,
    onChange,
}: EventScheduleSectionProps) {
    const handleCoordinateChange = (
        field: 'map_latitude' | 'map_longitude',
        nextValue: number | string,
        fallback: number,
    ) => {
        const parsedValue = Number(nextValue);

        onChange(
            field,
            Number.isFinite(parsedValue) ? parsedValue : fallback,
        );
    };

    return (
        <SectionCard title="Thời gian và địa điểm" padding="md">
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <DateField
                            mode="datetime"
                            label="Thời gian bắt đầu"
                            placeholder="Chọn thời gian bắt đầu"
                            value={value.start_date}
                            onChange={(nextValue) =>
                                onChange('start_date', nextValue ?? '')
                            }
                            error={errors.start_date}
                            required
                            dateTimePickerProps={{
                                valueFormat: 'DD-MM-YYYY HH:mm',
                                timePickerProps: {
                                    format: '24h',
                                },
                                clearable: true,
                            }}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <DateField
                            mode="datetime"
                            label="Thời gian kết thúc"
                            placeholder="Chọn thời gian kết thúc"
                            value={value.end_date}
                            onChange={(nextValue) =>
                                onChange('end_date', nextValue ?? '')
                            }
                            error={errors.end_date}
                            required
                            dateTimePickerProps={{
                                valueFormat: 'DD-MM-YYYY HH:mm',
                                timePickerProps: {
                                    format: '24h',
                                },
                                clearable: true,
                            }}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextareaField
                            label="Địa điểm tổ chức"
                            required
                            placeholder="Nhập địa điểm tổ chức"
                            value={value.location}
                            error={errors.location}
                            maxLength={3000}
                            onChange={(event) =>
                                onChange(
                                    'location',
                                    event.currentTarget.value,
                                )
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <NumberField
                            label="Kinh độ"
                            placeholder="Nhập kinh độ"
                            value={value.map_latitude}
                            onChange={(nextValue) =>
                                handleCoordinateChange(
                                    'map_latitude',
                                    nextValue,
                                    9.015078095064544,
                                )
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <NumberField
                            label="Vĩ độ"
                            placeholder="Nhập vĩ độ"
                            value={value.map_longitude}
                            onChange={(nextValue) =>
                                handleCoordinateChange(
                                    'map_longitude',
                                    nextValue,
                                    105.1891105688582,
                                )
                            }
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
