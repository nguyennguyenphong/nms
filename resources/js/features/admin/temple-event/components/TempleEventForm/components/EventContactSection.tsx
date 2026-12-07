import { Grid, Stack } from '@mantine/core';

import SectionCard from '@/shared/ui/layout/SectionCard';
import TextField from '@/shared/ui/forms/TextField';
import { useTranslation } from "@/shared/i18n";
import type { TempleEventFormData, TempleEventFormChange } from '@/features/admin/temple-event/components/TempleEventForm/types';

interface EventContactSectionProps {
    value: TempleEventFormData;
    errors: Partial<Record<keyof TempleEventFormData, string>>;
    required?: boolean;
    onChange: TempleEventFormChange;
}

export default function EventContactSection({
    value,
    errors,
    required = false,
    onChange,
}: EventContactSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t("cards.contactTempleEvent")}
            description={t("cards.contactTempleEventDescription")}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 4 }}>
                        <TextField
                            label={t("input.labels.contactPerson")}
                            placeholder={t("input.placeholders.contactPerson")}
                            required={required}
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
                            label={t("input.labels.contactPhone")}
                            placeholder={t("input.placeholders.contactPhone")}
                            required={required}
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
                            label={t("input.labels.contactEmail")}
                            placeholder={t("input.placeholders.contactEmail")}
                            required={required}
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
