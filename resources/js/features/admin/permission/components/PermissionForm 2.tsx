import { router, useForm } from '@inertiajs/react';
import { Grid, Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import type {
    PermissionFormData,
    PermissionItem,
} from '@/features/admin/permission/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface PermissionFormProps {
    item?: PermissionItem | null;
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
}

export default function PermissionForm({
    item,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
}: PermissionFormProps) {
    const { t } = useTranslation();
    const isUpdate = Boolean(item);

    const form = useForm<PermissionFormData>({
        permission_name: item?.permission_name ?? '',
        resource: item?.resource ?? '',
        action: item?.action ?? '',
        description: item?.description ?? '',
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
                    title={t('cards.permissionInformation')}
                    description={t('cards.permissionInformationDescription')}
                >
                    <Grid>
                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <TextField
                                required
                                autoFocus
                                label={t('permission.permissionName')}
                                placeholder={t('permission.permissionNamePlaceholder')}
                                value={form.data.permission_name}
                                error={form.errors.permission_name}
                                onChange={(event) =>
                                    form.setData(
                                        'permission_name',
                                        event.currentTarget.value,
                                    )
                                }
                            />
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <SwitchField
                                label={t('permission.isActive')}
                                checked={form.data.is_active}
                                error={form.errors.is_active}
                                onChange={(event) =>
                                    form.setData('is_active', event.currentTarget.checked)
                                }
                            />
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <TextField
                                required
                                label={t('permission.resource')}
                                placeholder={t('permission.resourcePlaceholder')}
                                value={form.data.resource}
                                error={form.errors.resource}
                                onChange={(event) =>
                                    form.setData('resource', event.currentTarget.value)
                                }
                            />
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, md: 6 }}>
                            <TextField
                                required
                                label={t('permission.action')}
                                placeholder={t('permission.actionPlaceholder')}
                                value={form.data.action}
                                error={form.errors.action}
                                onChange={(event) =>
                                    form.setData('action', event.currentTarget.value)
                                }
                            />
                        </Grid.Col>

                        <Grid.Col span={12}>
                            <TextareaField
                                label={t('permission.description')}
                                placeholder={t('permission.descriptionPlaceholder')}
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
