import { lazy } from 'react';

import type { RoleMenuPermissionCreateProps } from '@/features/admin/role-menu-permissions/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const RoleMenuPermissionForm = lazy(
    () =>
        import(
            '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/RoleMenuPermissionForm'
        ),
);

export default function RoleMenuPermissionCreate({
    roleOptions,
    menuOptions,
    protectedMenuIds = [],
    urls,
}: RoleMenuPermissionCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.roleMenuPermissionsCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.roleMenuPermissionsCreateTitle')}
                    description={t(
                        'pageHeader.roleMenuPermissionsCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.roleMenuPermissions',
                            ),
                            href: urls.index,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <LazySection height={280}>
                    <RoleMenuPermissionForm
                        roleOptions={roleOptions}
                        menuOptions={menuOptions}
                        protectedMenuIds={protectedMenuIds}
                        actionUrl={urls.store}
                        cancelUrl={urls.index}
                        method="post"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
