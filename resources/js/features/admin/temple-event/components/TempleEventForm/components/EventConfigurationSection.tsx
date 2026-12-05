
import { Grid, Stack } from '@mantine/core';

import SectionCard from '@/shared/ui/layout/SectionCard';
import SelectField from '@/shared/ui/forms/SelectField';
import NumberField from '@/shared/ui/forms/NumberField';
import CheckboxField from '@/shared/ui/forms/CheckboxField';

import type { TempleEventFormData, TempleEventFormChange, TempleEventFormProps } from '@/features/admin/temple-event/components/TempleEventForm/types';
import { useTranslation } from "@/shared/i18n";

interface EventConfigurationSectionProps {
    value: TempleEventFormData;
    errors: Partial<Record<keyof TempleEventFormData, string>>;
    eventStatuses: TempleEventFormProps['eventStatuses'];
    onChange: TempleEventFormChange;
}

export default function EventConfigurationSection({
    value,
    errors,
    eventStatuses,
    onChange,
}: EventConfigurationSectionProps) {
    const { t } = useTranslation();
    const handleMaxParticipantsChange = (nextValue: string | number) => {
        const parsed =
            typeof nextValue === 'number'
                ? nextValue
                : Number(nextValue);

        onChange(
            'max_participants',
            Number.isFinite(parsed) ? parsed : 0,
        );
    };

    return (
        <SectionCard title={t("cards.configurationTempleEvent")} description={t("cards.configurationTempleEventDescription")}>
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            label={t("input.labels.eventStatus")}
                            required
                            placeholder={t("input.placeholders.eventStatus")}
                            data={eventStatuses}
                            value={value.status || null}
                            error={errors.status}
                            onChange={(nextValue) =>
                                onChange('status', nextValue ?? '')
                            }
                            clearable
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <NumberField
                            label={t("input.labels.maxParticipants")}
                            placeholder={t("input.placeholders.maxParticipants")}
                            min={0}
                            max={100000}
                            value={value.max_participants}
                            onChange={handleMaxParticipantsChange}
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t("input.labels.requiresRegistration")}
                            checked={value.requires_registration}
                            onChange={(event) =>
                                onChange(
                                    'requires_registration',
                                    event.currentTarget.checked,
                                )
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t("input.labels.requiresApproval")}
                            checked={value.requires_approval}
                            onChange={(event) =>
                                onChange(
                                    'requires_approval',
                                    event.currentTarget.checked,
                                )
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t("input.labels.isPublic")}
                            checked={value.is_public}
                            onChange={(event) =>
                                onChange('is_public', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t("input.labels.isFeatured")}
                            checked={value.is_featured}
                            onChange={(event) =>
                                onChange('is_featured', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t("input.labels.isBreaking")}
                            checked={value.is_breaking}
                            onChange={(event) =>
                                onChange('is_breaking', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t("input.labels.isRepeatedMonthly")}
                            checked={value.is_repeated}
                            onChange={(event) =>
                                onChange('is_repeated', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t("input.labels.allowComment")}
                            checked={value.allow_comment}
                            onChange={(event) =>
                                onChange('allow_comment', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t("input.labels.allowShare")}
                            checked={value.allow_share}
                            onChange={(event) =>
                                onChange('allow_share', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t("input.labels.allowDownload")}
                            checked={value.allow_download}
                            onChange={(event) =>
                                onChange('allow_download', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>

                    <Grid.Col span={12}>
                        <CheckboxField
                            label={t("input.labels.allowPrint")}
                            checked={value.allow_print}
                            onChange={(event) =>
                                onChange('allow_print', event.currentTarget.checked)
                            }
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
