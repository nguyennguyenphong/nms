import { router, useForm } from '@inertiajs/react';
import { Grid, Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import type { RoleFormData, RoleItem } from '@/features/admin/role/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface RoleFormProps {
    item?: RoleItem | null;
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
}

export default function RoleForm({
    item,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
}: RoleFormProps) {
    const { t } = useTranslation();
    const isUpdate = Boolean(item);

    const form = useForm<RoleFormData>({
        role_name: item?.role_name ?? '',
        description: item?.description ?? '',
        is_system: item?.is_system ?? false,
        is_active: item?.is_active ?? true,
    });

    const handleSubmit = (event: SyntheticEvent<HTMLFormElement>) => {
        event.preventDefault();
        if (isUpdate) {
            form.put(actionUrl, { preserveScroll: true });
        } else {
            form.post(actionUrl, { preserveScroll: true });
        }
    };

    return (
        <form onSubmit={handleSubmit}>
            <Stack gap="md">
                <SectionCard
                    title={t('cards.roleInformation')}
                    description={t('cards.roleInformationDescription')}
                >
                    <Grid>
                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <TextField
                                required
                                autoFocus
                                disabled={Boolean(item?.is_system)}
                                label={t('role.roleName')}
                                placeholder={t('role.roleNamePlaceholder')}
                                value={form.data.role_name}
                                error={form.errors.role_name}
                                onChange={(event) =>
                                    form.setData('role_name', event.currentTarget.value)
                                }
                            />
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, md: 3 }}>
                            <SwitchField
                                label={t('role.isActive')}
                                disabled={Boolean(item?.is_system)}
                                checked={form.data.is_active}
                                error={form.errors.is_active}
                                onChange={(event) =>
                                    form.setData('is_active', event.currentTarget.checked)
                                }
                            />
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, md: 3 }}>
                            <SwitchField
                                label={t('role.isSystem')}
                                disabled={Boolean(item?.is_system)}
                                checked={form.data.is_system}
                                error={form.errors.is_system}
                                onChange={(event) =>
                                    form.setData('is_system', event.currentTarget.checked)
                                }
                            />
                        </Grid.Col>

                        <Grid.Col span={12}>
                            <TextareaField
                                label={t('role.description')}
                                placeholder={t('role.descriptionPlaceholder')}
                                value={form.data.description}
                                error={form.errors.description}
                                rows={3}
                                onChange={(event) =>
                                    form.setData('description', event.currentTarget.value)
                                }
                            />
                        </Grid.Col>
                    </Grid>
                </SectionCard>

                <AppActions
                    back={{
                        label: t('actions.cancel'),
                        onClick: () => router.visit(cancelUrl),
                    }}
                    delete={
                        deleteConfirmationUrl
                            ? {
                                  label: t('actions.delete'),
                                  onClick: () => router.visit(deleteConfirmationUrl),
                              }
                            : false
                    }
                    save={{
                        loading: form.processing,
                        label: t('actions.save'),
                    }}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
