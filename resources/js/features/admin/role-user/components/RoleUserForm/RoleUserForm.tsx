import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import { RoleUserInformationSection } from '@/features/admin/role-user/components/RoleUserForm/components';
import { useRoleUserForm } from '@/features/admin/role-user/components/RoleUserForm/hooks';
import type { RoleUserFormProps } from '@/features/admin/role-user/components/RoleUserForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function RoleUserForm({
    item,
    users,
    roles,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    searchUsersUrl,
}: RoleUserFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useRoleUserForm({ item, actionUrl });

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <RoleUserInformationSection
                    item={item}
                    users={users}
                    roles={roles}
                    searchUsersUrl={searchUsersUrl}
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
