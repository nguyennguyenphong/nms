import type { RoleMenuPermissionFormValues } from '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/types';
import type { SelectOption } from '@/features/admin/role-menu-permissions/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, SectionCard, SelectField, SwitchField } from '@/shared/ui';

interface RoleMenuPermissionSectionProps {
    data: RoleMenuPermissionFormValues;
    errors: Partial<Record<keyof RoleMenuPermissionFormValues, string>>;
    roleOptions: SelectOption[];
    menuOptions: SelectOption[];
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
    onChange,
}: RoleMenuPermissionSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard title={t('roleMenuPermissions.sectionTitle')}>
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        searchable
                        label={t('roleMenuPermissions.role')}
                        placeholder={t('roleMenuPermissions.rolePlaceholder')}
                        data={roleOptions}
                        value={data.role_id || null}
                        error={errors.role_id}
                        onChange={(value) => onChange('role_id', value ?? '')}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        searchable
                        label={t('roleMenuPermissions.menu')}
                        placeholder={t('roleMenuPermissions.menuPlaceholder')}
                        data={menuOptions}
                        value={data.menu_id || null}
                        error={errors.menu_id}
                        onChange={(value) => onChange('menu_id', value ?? '')}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SwitchField
                        label={t('roleMenuPermissions.canView')}
                        checked={data.can_view}
                        error={errors.can_view}
                        onChange={(e) =>
                            onChange('can_view', e.currentTarget.checked)
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SwitchField
                        label={t('roleMenuPermissions.isActive')}
                        checked={data.is_active}
                        error={errors.is_active}
                        onChange={(e) =>
                            onChange('is_active', e.currentTarget.checked)
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
