import { Grid, Stack } from '@mantine/core';

import type { DharmaVoiceFormData } from '@/features/admin/dharma-voice/components/DharmaVoiceForm/types';
import type {
    DharmaVoiceCategoryOption,
    SelectOption,
} from '@/features/admin/dharma-voice/types';
import type { ValidatedInertiaFormReturn } from '@/shared/forms/useValidatedInertiaForm';
import { useTranslation } from '@/shared/i18n';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import TinyMCEEditor from '@/shared/ui/forms/TinyMCEEditor';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface DharmaVoiceInfoSectionProps {
    form: ValidatedInertiaFormReturn<DharmaVoiceFormData>;
    categories: DharmaVoiceCategoryOption[];
    monastics: SelectOption[];
}

export default function DharmaVoiceInfoSection({
    form,
    categories,
    monastics,
}: DharmaVoiceInfoSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.dharmaVoiceInformation')}
            description={t('cards.dharmaVoiceInformationDescription')}
            padding="md"
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={12}>
                        <AppCombobox
                            label={t('input.labels.dharmaVoiceCategory')}
                            placeholder={t(
                                'input.placeholders.dharmaVoiceCategory',
                            )}
                            required
                            data={categories.map((category) => ({
                                value: String(category.id),
                                label: category.dharma_category_name,
                                disabled: !category.is_active,
                            }))}
                            value={form.data.category_id || null}
                            error={form.errors.category_id}
                            onChange={(value) =>
                                form.setField('category_id', value ?? '')
                            }
                            autoFocus
                            searchable
                            clearable
                        />
                    </Grid.Col>
                    <Grid.Col span={12}>
                        <TextField
                            label={t('input.labels.dharmaVoiceTitle')}
                            placeholder={t(
                                'input.placeholders.dharmaVoiceTitle',
                            )}
                            required
                            minLength={5}
                            maxLength={500}
                            value={form.data.title}
                            error={form.errors.title}
                            onChange={(event) =>
                                form.setField('title', event.currentTarget.value)
                            }
                        />
                    </Grid.Col>
                    <Grid.Col span={12}>
                        <TextField
                            label={t('input.labels.slug')}
                            placeholder={t('input.placeholders.slug')}
                            maxLength={255}
                            value={form.data.slug}
                            error={form.errors.slug}
                            description={t('input.helptexts.slug')}
                            onChange={(event) =>
                                form.setField('slug', event.currentTarget.value)
                            }
                        />
                    </Grid.Col>
                    <Grid.Col span={12}>
                        <SwitchField
                            label={t('input.labels.hasAccount')}
                            checked={form.data.has_account}
                            onChange={(event) => {
                                const checked = event.currentTarget.checked;
                                form.setField('has_account', checked);
                                if (checked) {
                                    form.setField('monastic_name', '');
                                } else {
                                    form.setField('monastic_id', '');
                                }
                            }}
                        />
                    </Grid.Col>
                    <Grid.Col span={12}>
                        {form.data.has_account ? (
                            <AppCombobox
                                label={t('input.labels.monastic')}
                                placeholder={t('input.placeholders.monastic')}
                                data={monastics}
                                value={form.data.monastic_id || null}
                                error={form.errors.monastic_id}
                                onChange={(value) =>
                                    form.setField('monastic_id', value ?? '')
                                }
                            />
                        ) : (
                            <TextField
                                label={t('input.labels.monasticName')}
                                placeholder={t(
                                    'input.placeholders.monasticName',
                                )}
                                maxLength={255}
                                value={form.data.monastic_name}
                                error={form.errors.monastic_name}
                                onChange={(event) =>
                                    form.setField(
                                        'monastic_name',
                                        event.currentTarget.value,
                                    )
                                }
                            />
                        )}
                    </Grid.Col>
                    <Grid.Col span={12}>
                        <TextareaField
                            label={t('input.labels.description')}
                            placeholder={t('input.placeholders.description')}
                            value={form.data.description}
                            error={form.errors.description}
                            onChange={(event) =>
                                form.setField(
                                    'description',
                                    event.currentTarget.value,
                                )
                            }
                        />
                    </Grid.Col>
                    <Grid.Col span={12}>
                        <TinyMCEEditor
                            label={t('input.labels.content')}
                            value={form.data.content}
                            error={form.errors.content}
                            onChange={(content) =>
                                form.setField('content', content)
                            }
                            placeholder={t('input.placeholders.content')}
                            toolbar="full"
                            minHeight={450}
                            uploadContext="temple-retreats"
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
