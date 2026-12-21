import type { RoleMenuPermissionFormValues } from '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/types';
import type { SelectOption } from '@/features/admin/role-menu-permissions/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, AppStack, FeedbackAlert, SectionCard } from '@/shared/ui';
import AppCombobox from '@/shared/ui/combobox/AppCombobox';
import { Icon } from '@/shared/ui/icons/Icon';

interface RoleMenuPermissionSectionProps {
    data: RoleMenuPermissionFormValues;
    errors: Partial<Record<keyof RoleMenuPermissionFormValues, string>>;
    roleOptions: SelectOption[];
    menuOptions: SelectOption[];
    protectedMenuIds: string[];
    onChange: <K extends keyof RoleMenuPermissionFormValues>(
        key: K,
        value: RoleMenuPermissionFormValues[K],
    ) => void;
}

export default function RoleMenuPermissionSection({
    data,
    errors,
    roleOptions,
    menuOptions,
    protectedMenuIds,
    onChange,
}: RoleMenuPermissionSectionProps) {
    const { t } = useTranslation();

    const handleMenuChange = (nextValue: string | null) => {
        const resolvedMenuId = nextValue ?? '';
        onChange('menu_id', resolvedMenuId);

        if (resolvedMenuId !== '' && protectedMenuIds.includes(resolvedMenuId)) {
            onChange('can_view', true);
            onChange('is_active', true);
        }
    };

    return (
        <SectionCard
            title={t('roleMenuPermissions.sectionTitle')}
            description={t('roleMenuPermissions.sectionDescription')}
        >
            <AppStack gap="md">
                <AppGrid>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <AppCombobox
                            required
                            autoFocus
                            searchable
                            clearable
                            label={t('roleMenuPermissions.role')}
                            placeholder={t('roleMenuPermissions.rolePlaceholder')}
                            description={t('roleMenuPermissions.roleHelpText')}
                            data={roleOptions}
                            value={data.role_id || null}
                            error={errors.role_id}
                            onChange={(value) => onChange('role_id', value ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <AppCombobox
                            required
                            searchable
                            clearable
                            label={t('roleMenuPermissions.menu')}
                            placeholder={t('roleMenuPermissions.menuPlaceholder')}
                            description={t('roleMenuPermissions.menuHelpText')}
                            data={menuOptions}
                            value={data.menu_id || null}
                            error={errors.menu_id}
                            onChange={handleMenuChange}
                        />
                    </AppGrid.Col>
                </AppGrid>

                <FeedbackAlert
                    color="blue"
                    icon={<Icon name="infoCircle" size={18} />}
                    title={t('roleMenuPermissions.hierarchyNoticeTitle')}
                >
                    {t('roleMenuPermissions.hierarchyNoticeDescription')}
                </FeedbackAlert>
            </AppStack>
        </SectionCard>
    );
}
