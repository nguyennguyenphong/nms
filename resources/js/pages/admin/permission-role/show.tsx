import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import type {
    PermissionRoleItem,
    SelectOption,
} from '@/features/admin/permission-role/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const PermissionRoleForm = lazy(
    () =>
        import(
            '@/features/admin/permission-role/components/PermissionRoleForm/PermissionRoleForm'
        ),
);

interface PermissionRoleShowProps {
    item: PermissionRoleItem;
    roles: SelectOption[];
    permissions: SelectOption[];
    urls: {
        list: string;
        update: string;
        deleteConfirmation?: string | null;
        searchPermissions?: string;
    };
}

export default function PermissionRoleShow({
    item,
    roles,
    permissions,
    urls,
}: PermissionRoleShowProps) {
    const { t } = useTranslation();
    const displayLabel = `${item.role_name ?? item.role_id} - ${item.permission_name ?? item.permission_id}`;

    return (
        <AdminLayout title={displayLabel}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.permissionRoleDetailTitle')}
                    description={t('pageHeader.permissionRoleDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.permissionRoles'),
                            href: urls.list,
                        },
                        { label: displayLabel },
                    ]}
                />

                <Suspense fallback={<Skeleton height={320} animate />}>
                    <PermissionRoleForm
                        item={item}
                        roles={roles}
                        permissions={permissions}
                        actionUrl={urls.update}
                        cancelUrl={urls.list}
                        deleteConfirmationUrl={urls.deleteConfirmation}
                        searchPermissionsUrl={urls.searchPermissions}
                    />
                </Suspense>
            </Stack>
        </AdminLayout>
    );
}
