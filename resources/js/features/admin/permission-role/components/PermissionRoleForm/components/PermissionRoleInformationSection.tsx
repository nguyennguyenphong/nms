import { Grid } from '@mantine/core';

import type {
    PermissionRoleFormChange,
    PermissionRoleFormData,
} from '@/features/admin/permission-role/components/PermissionRoleForm/types';
import type { SelectOption } from '@/features/admin/permission-role/types';
import { useTranslation } from '@/shared/i18n';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface PermissionRoleInformationSectionProps {
    roles: SelectOption[];
    permissions: SelectOption[];
    value: PermissionRoleFormData;
    errors: Partial<Record<keyof PermissionRoleFormData, string>>;
    onChange: PermissionRoleFormChange;
}

export default function PermissionRoleInformationSection({
    roles,
    permissions,
    value,
    errors,
    onChange,
}: PermissionRoleInformationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.permissionRoleInformation')}
            description={t('cards.permissionRoleInformationDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        searchable
                        label={t('permissionRole.role')}
                        placeholder={t('permissionRole.rolePlaceholder')}
                        data={roles}
                        value={value.role_id || null}
                        error={errors.role_id}
                        onChange={(nextValue) => onChange('role_id', nextValue ?? '')}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        searchable
                        label={t('permissionRole.permission')}
                        placeholder={t('permissionRole.permissionPlaceholder')}
                        data={permissions}
                        value={value.permission_id || null}
                        error={errors.permission_id}
                        onChange={(nextValue) =>
                            onChange('permission_id', nextValue ?? '')
                        }
                    />
                </Grid.Col>

                <Grid.Col span={12}>
                    <SwitchField
                        label={t('permissionRole.isActive')}
                        checked={value.is_active}
                        error={errors.is_active}
                        onChange={(event) =>
                            onChange('is_active', event.currentTarget.checked)
                        }
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
