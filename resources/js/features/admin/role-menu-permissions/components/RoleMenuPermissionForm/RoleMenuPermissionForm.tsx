import { lazy } from 'react';

import { useRoleMenuPermissionForm } from '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/hooks/useRoleMenuPermissionForm';
import type { RoleMenuPermissionFormProps } from '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppStack, LazySection } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';

const RoleMenuPermissionSection = lazy(
    () =>
        import(
            '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/components/RoleMenuPermissionSection'
        ),
);

const RoleMenuPermissionStatusSection = lazy(
    () =>
        import(
            '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/components/RoleMenuPermissionStatusSection'
        ),
);

export default function RoleMenuPermissionForm({
    item,
    roleOptions,
    menuOptions,
    protectedMenuIds = [],
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: RoleMenuPermissionFormProps) {
    const { t } = useTranslation();
    const { data, setField, processing, errors, handleSubmit } =
        useRoleMenuPermissionForm({ item, actionUrl, method });

    const isProtectedMenu =
        (data.menu_id !== '' && protectedMenuIds.includes(data.menu_id)) ||
        (Boolean(item?.is_protected_menu) && data.menu_id === item?.menu_id);

    return (
        <form onSubmit={handleSubmit}>
            <AppStack>
                <LazySection height={220}>
                    <RoleMenuPermissionSection
                        data={data}
                        errors={errors}
                        roleOptions={roleOptions}
                        menuOptions={menuOptions}
                        protectedMenuIds={protectedMenuIds}
                        onChange={setField}
                    />
                </LazySection>

                <LazySection height={180}>
                    <RoleMenuPermissionStatusSection
                        data={data}
                        errors={errors}
                        isProtectedMenu={isProtectedMenu}
                        onChange={setField}
                    />
                </LazySection>

                <AppActions
                    back={{ href: cancelUrl, label: t('actions.backToList') }}
                    save={{ loading: processing, label: t('actions.save') }}
                    delete={
                        item && deleteConfirmationUrl && !isProtectedMenu
                            ? {
                                  show: true,
                                  href: deleteConfirmationUrl,
                                  label: t('actions.delete'),
                              }
                            : false
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </AppStack>
        </form>
    );
}
