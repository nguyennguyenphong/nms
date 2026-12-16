import { Grid } from '@mantine/core';

import type {
    RoleFormChange,
    RoleFormData,
} from '@/features/admin/role/components/RoleForm/types';
import { useTranslation } from '@/shared/i18n';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface RoleInformationSectionProps {
    value: RoleFormData;
    errors: Partial<Record<keyof RoleFormData, string>>;
    isSystemRole: boolean;
    onChange: RoleFormChange;
}

export default function RoleInformationSection({
    value,
    errors,
    isSystemRole,
    onChange,
}: RoleInformationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.roleInformation')}
            description={t('cards.roleInformationDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        autoFocus
                        disabled={isSystemRole}
                        label={t('role.roleName')}
                        placeholder={t('role.roleNamePlaceholder')}
                        value={value.role_name}
                        error={errors.role_name}
                        onChange={(event) =>
                            onChange('role_name', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 3 }}>
                    <SwitchField
                        disabled={isSystemRole}
                        label={t('role.isActive')}
                        checked={value.is_active}
                        error={errors.is_active}
                        onChange={(event) =>
                            onChange('is_active', event.currentTarget.checked)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 3 }}>
                    <SwitchField
                        disabled={isSystemRole}
                        label={t('role.isSystem')}
                        checked={value.is_system}
                        error={errors.is_system}
                        onChange={(event) =>
                            onChange('is_system', event.currentTarget.checked)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={12}>
                    <TextareaField
                        label={t('role.description')}
                        placeholder={t('role.descriptionPlaceholder')}
                        value={value.description}
                        error={errors.description}
                        rows={3}
                        onChange={(event) =>
                            onChange('description', event.currentTarget.value)
                        }
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
