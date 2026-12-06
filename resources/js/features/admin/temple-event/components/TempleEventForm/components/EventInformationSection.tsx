import { Grid, Stack } from '@mantine/core';

import SectionCard from '@/shared/ui/layout/SectionCard';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import TextField from '@/shared/ui/forms/TextField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TipTapRichEditor from '@/shared/ui/forms/TipTapRichEditor';
import { useTranslation } from "@/shared/i18n";
import type { TempleEventFormChange, TempleEventFormData, TempleEventFormProps } from '@/features/admin/temple-event/components/TempleEventForm/types';
import TinyMCEEditor from '@/shared/ui/forms/TinyMCEEditor/TinyMCEEditor';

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
    const { t } = useTranslation();

    return (
        <SectionCard title={t('cards.eventInformation')} description={t('cards.eventInformationDescription')}>
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={12}>
                        <TinyMCEEditor
                            label={t('input.labels.content')}
                            placeholder={t('input.placeholders.content')}
                            value={value.content}
                            onChange={(nextHtml) => onChange('content', nextHtml)}
                            error={errors.content}
                            required
                            toolbar="full"
                            minHeight={450}
                            uploadContext="temple-events"
                        />
                    </Grid.Col>
                    <Grid.Col span={12}>
                        <AppCombobox
                            required
                            autoFocus
                            label={t('input.labels.eventCategory')}
                            placeholder={t('input.placeholders.eventCategory')}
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
                            label={t('input.labels.eventName')}
                            placeholder={t('input.placeholders.eventName')}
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
                            label={t('input.labels.slug')}
                            placeholder={t('input.placeholders.slug')}
                            description={t('input.helptexts.slug')}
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
                            label={t('input.labels.eventType')}
                            placeholder={t('input.placeholders.eventType')}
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
                            label={t('input.labels.description')}
                            required
                            placeholder={t('input.placeholders.description')}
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
                            label={t('input.labels.content')}
                            placeholder={t('input.placeholders.content')}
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
                            uploadContext="temple-events"
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
