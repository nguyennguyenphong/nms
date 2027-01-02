import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import { RoleInformationSection } from '@/features/admin/role/components/RoleForm/components';
import { useRoleForm } from '@/features/admin/role/components/RoleForm/hooks';
import type { RoleFormProps } from '@/features/admin/role/components/RoleForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function RoleForm({
    item,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
}: RoleFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useRoleForm({ item, actionUrl });
    const isSystemRole = Boolean(item?.is_system);

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <RoleInformationSection
                    value={form.data}
                    errors={form.errors}
                    isSystemRole={isSystemRole}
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
