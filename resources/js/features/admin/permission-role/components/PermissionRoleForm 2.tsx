import { router, useForm } from '@inertiajs/react';
import { Grid, Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import type {
    PermissionRoleFormData,
    PermissionRoleItem,
    SelectOption,
} from '@/features/admin/permission-role/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface PermissionRoleFormProps {
    item?: PermissionRoleItem | null;
    roles: SelectOption[];
    permissions: SelectOption[];
    actionUrl: string;
    cancelUrl: string;
    deleteConfirmationUrl?: string | null;
}

export default function PermissionRoleForm({
    item,
    roles,
    permissions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
}: PermissionRoleFormProps) {
    const { t } = useTranslation();
    const isUpdate = Boolean(item);

    const form = useForm<PermissionRoleFormData>({
        role_id: item ? String(item.role_id) : '',
        permission_id: item ? String(item.permission_id) : '',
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
                    title={t('cards.permissionRoleInformation')}
                    description={t('cards.permissionRoleInformationDescription')}
                >
                    <Grid>
                        <Grid.Col span={{ base: 12, md: 5 }}>
                            <SelectField
                                required
                                label={t('permissionRole.role')}
                                placeholder={t('permissionRole.rolePlaceholder')}
                                data={roles}
                                value={form.data.role_id || null}
                                error={form.errors.role_id}
                                onChange={(nextValue: string | null) =>
                                    form.setData('role_id', nextValue ?? '')
                                }
                                searchable
                                clearable
                            />
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, md: 5 }}>
                            <SelectField
                                required
                                label={t('permissionRole.permission')}
                                placeholder={t('permissionRole.permissionPlaceholder')}
                                data={permissions}
                                value={form.data.permission_id || null}
                                error={form.errors.permission_id}
                                onChange={(nextValue: string | null) =>
                                    form.setData('permission_id', nextValue ?? '')
                                }
                                searchable
                                clearable
                            />
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, md: 2 }}>
                            <SwitchField
                                label={t('permissionRole.isActive')}
                                checked={form.data.is_active}
                                error={form.errors.is_active}
                                onChange={(event) =>
                                    form.setData('is_active', event.currentTarget.checked)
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
