import { Grid, Stack } from '@mantine/core';

import { useCategoryForm } from '@/features/admin/dharma-voice-category/hooks';
import type { CategoryFormProps } from '@/features/admin/dharma-voice-category/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';
import NumberField from '@/shared/ui/forms/NumberField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

export default function CategoryForm({
    item,
    indexUrl,
    actionUrl,
    deleteUrl,
}: CategoryFormProps) {
    const { t } = useTranslation();
    const form = useCategoryForm(item);

    const submit = form.submitWithValidation({
        actionUrl,
        method: item ? 'put' : 'post',
        visitOptions: { preserveScroll: true },
    });

    return (
        <form onSubmit={submit} noValidate>
            <Stack gap="md">
                <SectionCard
                    title={t('cards.dharmaVoiceCategoryFormTitle')}
                    description={t('cards.dharmaVoiceCategoryFormDescription')}
                    padding="md"
                >
                    <Grid>
                        <Grid.Col span={{ base: 12, md: 8 }}>
                            <TextField
                                label={t(
                                    'input.labels.dharmaVoiceCategoryName',
                                )}
                                placeholder={t(
                                    'input.placeholders.dharmaVoiceCategoryName',
                                )}
                                required
                                autoFocus
                                minLength={5}
                                maxLength={255}
                                value={form.data.dharma_category_name}
                                error={form.errors.dharma_category_name}
                                onChange={(event) =>
                                    form.setField(
                                        'dharma_category_name',
                                        event.currentTarget.value,
                                    )
                                }
                            />
                        </Grid.Col>
                        <Grid.Col span={{ base: 12, md: 4 }}>
                            <NumberField
                                label={t('input.labels.displayOrder')}
                                placeholder={t(
                                    'input.placeholders.displayOrder',
                                )}
                                min={1}
                                max={9998}
                                value={form.data.display_order}
                                error={form.errors.display_order}
                                onChange={(value) =>
                                    form.setField(
                                        'display_order',
                                        value === '' ? '' : String(value),
                                    )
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
                                    form.setField(
                                        'slug',
                                        event.currentTarget.value,
                                    )
                                }
                            />
                        </Grid.Col>
                        <Grid.Col span={12}>
                            <TextareaField
                                label={t('input.labels.description')}
                                placeholder={t(
                                    'input.placeholders.description',
                                )}
                                value={form.data.description}
                                error={form.errors.description}
                                maxLength={2000}
                                onChange={(event) =>
                                    form.setField(
                                        'description',
                                        event.currentTarget.value,
                                    )
                                }
                            />
                        </Grid.Col>
                        <Grid.Col span={12}>
                            <SwitchField
                                label={t('input.labels.active')}
                                description={t('input.helptexts.active')}
                                checked={form.data.is_active}
                                error={form.errors.is_active}
                                onChange={(event) =>
                                    form.setField(
                                        'is_active',
                                        event.currentTarget.checked,
                                    )
                                }
                            />
                        </Grid.Col>
                    </Grid>
                </SectionCard>
                <AppActions
                    back={{ href: indexUrl, label: t('actions.backToList') }}
                    save={{
                        loading: form.processing,
                        label: t('actions.save'),
                    }}
                    delete={
                        item && deleteUrl
                            ? {
                                  show: true,
                                  href: deleteUrl,
                                  label: t('actions.delete'),
                              }
                            : false
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
