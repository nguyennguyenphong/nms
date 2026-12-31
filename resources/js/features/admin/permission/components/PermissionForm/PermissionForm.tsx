import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import { PermissionInformationSection } from '@/features/admin/permission/components/PermissionForm/components';
import { usePermissionForm } from '@/features/admin/permission/components/PermissionForm/hooks';
import type { PermissionFormProps } from '@/features/admin/permission/components/PermissionForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function PermissionForm({
    item,
    resources,
    actions,
    existingActionsByResource = {},
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
}: PermissionFormProps) {
    const { t } = useTranslation();
    const { form, submit } = usePermissionForm({ item, actionUrl });

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <PermissionInformationSection
                    resources={resources}
                    actions={actions}
                    existingActionsByResource={existingActionsByResource}
                    isCoreProtected={Boolean(item?.is_core_protected)}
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
