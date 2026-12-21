import { Grid } from '@mantine/core';

import type {
    PermissionFormChange,
    PermissionFormData,
} from '@/features/admin/permission/components/PermissionForm/types';
import type { SelectOption } from '@/features/admin/permission/types';
import { useTranslation } from '@/shared/i18n';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface PermissionInformationSectionProps {
    resources: SelectOption[];
    actions: SelectOption[];
    existingActionsByResource: Record<string, string[]>;
    isCoreProtected?: boolean;
    value: PermissionFormData;
    errors: Partial<Record<keyof PermissionFormData, string>>;
    onChange: PermissionFormChange;
}

export default function PermissionInformationSection({
    resources,
    actions,
    existingActionsByResource,
    isCoreProtected = false,
    value,
    errors,
    onChange,
}: PermissionInformationSectionProps) {
    const { t } = useTranslation();
    const usedActions = value.resource
        ? (existingActionsByResource[value.resource] ?? [])
        : [];
    const actionOptions = actions.map((option) => {
        const isUsed = usedActions.includes(option.value);

        return {
            value: option.value,
            label: isUsed
                ? `${option.label} (${t('permission.alreadyExists')})`
                : option.label,
            disabled: isUsed,
        };
    });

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
                        checked={isCoreProtected ? true : value.is_active}
                        disabled={isCoreProtected}
                        error={errors.is_active}
                        onChange={(event) => {
                            if (!isCoreProtected) {
                                onChange('is_active', event.currentTarget.checked);
                            }
                        }}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        searchable
                        disabled={isCoreProtected}
                        label={t('permission.resource')}
                        placeholder={t('permission.resourcePlaceholder')}
                        data={resources}
                        value={value.resource || null}
                        error={errors.resource}
                        onChange={(nextValue) => {
                            const nextResource = nextValue ?? '';
                            onChange('resource', nextResource);

                            const nextUsedActions = nextResource
                                ? (existingActionsByResource[nextResource] ?? [])
                                : [];
                            if (
                                value.action &&
                                nextUsedActions.includes(value.action)
                            ) {
                                onChange('action', '');
                            }
                        }}
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        searchable
                        disabled={isCoreProtected}
                        label={t('permission.action')}
                        placeholder={t('permission.actionPlaceholder')}
                        data={actionOptions}
                        value={value.action || null}
                        error={errors.action}
                        onChange={(nextValue) =>
                            onChange('action', nextValue ?? '')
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
                {isCoreProtected ? (
                    <Grid.Col span={12}>
                        <FeedbackAlert
                            color="yellow"
                            icon={<Icon name="shieldCheck" size={18} />}
                        >
                            {t('permission.messages.coreProtectedNotice')}
                        </FeedbackAlert>
                    </Grid.Col>
                ) : null}
            </Grid>
        </SectionCard>
    );
}
