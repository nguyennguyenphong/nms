import { Grid, Stack } from '@mantine/core';

import SectionCard from '@/shared/ui/layout/SectionCard';
import DateField from '@/shared/ui/forms/DateField/DateField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import NumberField from '@/shared/ui/forms/NumberField';
import { useTranslation } from "@/shared/i18n";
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
    const { t } = useTranslation();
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
        <SectionCard title={t('cards.eventSchedule')} description={t('cards.eventScheduleDescription')}>
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <DateField
                            mode="datetime"
                            label={t("input.labels.startDate")}
                            placeholder={t("input.placeholders.startDate")}
                            value={value.start_date}
                            onChange={(nextValue) =>
                                onChange('start_date', nextValue ?? '')
                            }
                            error={errors.start_date}
                            required
                            dateTimePickerProps={{
                                valueFormat: 'DD-MM-YYYY HH:mm:ss',
                                timePickerProps: {
                                    format: '24h',
                                    withSeconds: true,
                                },
                                clearable: true,
                            }}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <DateField
                            mode="datetime"
                            label={t("input.labels.endDate")}
                            placeholder={t("input.placeholders.endDate")}
                            value={value.end_date}
                            onChange={(nextValue) =>
                                onChange('end_date', nextValue ?? '')
                            }
                            error={errors.end_date}
                            required
                            dateTimePickerProps={{
                                valueFormat: 'DD-MM-YYYY HH:mm:ss',
                                timePickerProps: {
                                    format: '24h',
                                    withSeconds: true,
                                },
                                clearable: true,
                            }}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <TextareaField
                            label={t("input.labels.location")}
                            required
                            placeholder={t("input.placeholders.location")}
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
                            label={t("input.labels.mapLatitude")}
                            placeholder={t("input.placeholders.mapLatitude")}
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
                            label={t("input.labels.mapLongitude")}
                            placeholder={t("input.placeholders.mapLongitude")}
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
