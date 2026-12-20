import RoleMenuPermissionSection from '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/components/RoleMenuPermissionSection';
import { useRoleMenuPermissionForm } from '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/hooks/useRoleMenuPermissionForm';
import type { RoleMenuPermissionFormProps } from '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppStack } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';

export default function RoleMenuPermissionForm({
    item,
    roleOptions,
    menuOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: RoleMenuPermissionFormProps) {
    const { t } = useTranslation();
    const { data, setData, processing, errors, handleSubmit } =
        useRoleMenuPermissionForm({ item, actionUrl, method });

    return (
        <form onSubmit={handleSubmit}>
            <AppStack>
                <RoleMenuPermissionSection
                    data={data}
                    errors={errors}
                    roleOptions={roleOptions}
                    menuOptions={menuOptions}
                    onChange={setData}
                />

                <AppActions
                    back={{ href: cancelUrl, label: t('actions.backToList') }}
                    save={{ loading: processing, label: t('actions.save') }}
                    delete={
                        item && deleteConfirmationUrl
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
