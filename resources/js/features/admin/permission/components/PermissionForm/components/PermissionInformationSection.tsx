import { Grid } from '@mantine/core';

import type {
    PermissionFormChange,
    PermissionFormData,
} from '@/features/admin/permission/components/PermissionForm/types';
import { useTranslation } from '@/shared/i18n';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface PermissionInformationSectionProps {
    value: PermissionFormData;
    errors: Partial<Record<keyof PermissionFormData, string>>;
    onChange: PermissionFormChange;
}

export default function PermissionInformationSection({
    value,
    errors,
    onChange,
}: PermissionInformationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.permissionInformation')}
            description={t('cards.permissionInformationDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        autoFocus
                        label={t('permission.permissionName')}
                        placeholder={t('permission.permissionNamePlaceholder')}
                        value={value.permission_name}
                        error={errors.permission_name}
                        onChange={(event) =>
                            onChange('permission_name', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <SwitchField
                        label={t('permission.isActive')}
                        checked={value.is_active}
                        error={errors.is_active}
                        onChange={(event) =>
                            onChange('is_active', event.currentTarget.checked)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        label={t('permission.resource')}
                        placeholder={t('permission.resourcePlaceholder')}
                        value={value.resource}
                        error={errors.resource}
                        onChange={(event) =>
                            onChange('resource', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        label={t('permission.action')}
                        placeholder={t('permission.actionPlaceholder')}
                        value={value.action}
                        error={errors.action}
                        onChange={(event) =>
                            onChange('action', event.currentTarget.value)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={12}>
                    <TextareaField
                        label={t('permission.description')}
                        placeholder={t('permission.descriptionPlaceholder')}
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
