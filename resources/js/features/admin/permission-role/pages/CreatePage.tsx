import { Stack } from '@mantine/core';
import { lazy } from 'react';

import type { SelectOption } from '@/features/admin/permission-role/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const PermissionRoleForm = lazy(
    () =>
        import(
            '@/features/admin/permission-role/components/PermissionRoleForm/PermissionRoleForm'
        ),
);

export interface PermissionRoleCreateProps {
    roles: SelectOption[];
    permissions: SelectOption[];
    urls: {
        list: string;
        store: string;
        searchPermissions?: string;
    };
}

export default function CreatePage({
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
                    description={t(
                        'pageHeader.permissionRoleCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.permissionRoles'),
                            href: urls.list,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <LazySection height={320}>
                    <PermissionRoleForm
                        roles={roles}
                        permissions={permissions}
                        actionUrl={urls.store}
                        cancelUrl={urls.list}
                        searchPermissionsUrl={urls.searchPermissions}
                    />
                </LazySection>
            </Stack>
        </AdminLayout>
    );
}
