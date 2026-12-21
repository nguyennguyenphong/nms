import { lazy } from 'react';

import type { RoleMenuPermissionShowProps } from '@/features/admin/role-menu-permissions/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const RoleMenuPermissionForm = lazy(
    () =>
        import(
            '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/RoleMenuPermissionForm'
        ),
);

export default function RoleMenuPermissionShow({
    item,
    roleOptions,
    menuOptions,
    protectedMenuIds = [],
    urls,
}: RoleMenuPermissionShowProps) {
    const { t } = useTranslation();
    const label = `${item.role_name ?? item.role_id} — ${item.menu_title ?? item.menu_id}`;

    return (
        <AdminLayout title={t('pageHeader.roleMenuPermissionsDetailTitle')}>
            <AppStack>
                <PageHeader
                    title={label}
                    description={t(
                        'pageHeader.roleMenuPermissionsDetailDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.roleMenuPermissions',
                            ),
                            href: urls.index,
                        },
                        { label },
                    ]}
                />

                <LazySection height={280}>
                    <RoleMenuPermissionForm
                        item={item}
                        roleOptions={roleOptions}
                        menuOptions={menuOptions}
                        protectedMenuIds={protectedMenuIds}
                        actionUrl={urls.update}
                        cancelUrl={urls.index}
                        deleteConfirmationUrl={urls.deleteConfirmation}
                        method="put"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
