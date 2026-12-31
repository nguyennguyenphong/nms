import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import { PermissionRoleInformationSection } from '@/features/admin/permission-role/components/PermissionRoleForm/components';
import { usePermissionRoleForm } from '@/features/admin/permission-role/components/PermissionRoleForm/hooks';
import type { PermissionRoleFormProps } from '@/features/admin/permission-role/components/PermissionRoleForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function PermissionRoleForm({
    item,
    roles,
    permissions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    searchPermissionsUrl,
}: PermissionRoleFormProps) {
    const { t } = useTranslation();
    const { form, submit } = usePermissionRoleForm({ item, actionUrl });

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <PermissionRoleInformationSection
                    permissionRoleId={item?.id}
                    isProtectedLockout={Boolean(item?.is_protected_lockout)}
                    roles={roles}
                    permissions={permissions}
                    searchPermissionsUrl={searchPermissionsUrl}
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setField}
                />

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
