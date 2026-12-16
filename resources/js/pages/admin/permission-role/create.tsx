import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import type { SelectOption } from '@/features/admin/permission-role/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const PermissionRoleForm = lazy(
    () =>
        import(
            '@/features/admin/permission-role/components/PermissionRoleForm/PermissionRoleForm'
        ),
);

interface PermissionRoleCreateProps {
    roles: SelectOption[];
    permissions: SelectOption[];
    urls: {
        list: string;
        store: string;
        searchPermissions?: string;
    };
}

export default function PermissionRoleCreate({
    roles,
    permissions,
    urls,
}: PermissionRoleCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.permissionRoleCreateTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.permissionRoleCreateTitle')}
                    description={t('pageHeader.permissionRoleCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.permissionRoles'),
                            href: urls.list,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <Suspense fallback={<Skeleton height={320} animate />}>
                    <PermissionRoleForm
                        roles={roles}
                        permissions={permissions}
                        actionUrl={urls.store}
                        cancelUrl={urls.list}
                        searchPermissionsUrl={urls.searchPermissions}
                    />
                </Suspense>
            </Stack>
        </AdminLayout>
    );
}
