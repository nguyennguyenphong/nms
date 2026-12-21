import type { RoleMenuPermissionFormValues } from '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    AppStack,
    FeedbackAlert,
    SectionCard,
    SwitchField,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface RoleMenuPermissionStatusSectionProps {
    data: RoleMenuPermissionFormValues;
    errors: Partial<Record<keyof RoleMenuPermissionFormValues, string>>;
    isProtectedMenu: boolean;
    onChange: <K extends keyof RoleMenuPermissionFormValues>(
        key: K,
        value: RoleMenuPermissionFormValues[K],
    ) => void;
}

export default function RoleMenuPermissionStatusSection({
    data,
    errors,
    isProtectedMenu,
    onChange,
}: RoleMenuPermissionStatusSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('roleMenuPermissions.statusSectionTitle')}
            description={t('roleMenuPermissions.statusSectionDescription')}
        >
            <AppStack gap="md">
                <AppGrid>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SwitchField
                            label={t('roleMenuPermissions.canView')}
                            description={t('roleMenuPermissions.canViewHelpText')}
                            checked={isProtectedMenu ? true : data.can_view}
                            disabled={isProtectedMenu}
                            error={errors.can_view}
                            onChange={(e) => {
                                if (!isProtectedMenu) {
                                    onChange('can_view', e.currentTarget.checked);
                                }
                            }}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SwitchField
                            label={t('roleMenuPermissions.isActive')}
                            description={t('roleMenuPermissions.isActiveHelpText')}
                            checked={isProtectedMenu ? true : data.is_active}
                            disabled={isProtectedMenu}
                            error={errors.is_active}
                            onChange={(e) => {
                                if (!isProtectedMenu) {
                                    onChange('is_active', e.currentTarget.checked);
                                }
                            }}
                        />
                    </AppGrid.Col>
                </AppGrid>

                {isProtectedMenu && (
                    <FeedbackAlert
                        color="yellow"
                        icon={<Icon name="shieldCheck" size={18} />}
                        title={t('roleMenuPermissions.protectedMenuNoticeTitle')}
                    >
                        {t('roleMenuPermissions.protectedMenuNoticeDescription')}
                    </FeedbackAlert>
                )}
            </AppStack>
        </SectionCard>
    );
}
