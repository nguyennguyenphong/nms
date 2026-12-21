import type { TempleMenuFormValues } from '@/features/admin/temple-menus/components/TempleMenuForm/types';
import type { SelectOption } from '@/features/admin/temple-menus/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    AppStack,
    FeedbackAlert,
    NumberField,
    SectionCard,
    SelectField,
    SwitchField,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface MenuHierarchySectionProps {
    data: TempleMenuFormValues;
    errors: Partial<Record<keyof TempleMenuFormValues, string>>;
    guardOptions: SelectOption[];
    visibilityOptions: SelectOption[];
    typeOptions: SelectOption[];
    targetOptions: SelectOption[];
    parentOptions: SelectOption[];
    onChange: <K extends keyof TempleMenuFormValues>(
        key: K,
        value: TempleMenuFormValues[K],
    ) => void;
}

const PROTECTED_SLUGS = new Set([
    'role-menu-permissions',
    'group-system-management',
]);

export default function MenuHierarchySection({
    data,
    errors,
    guardOptions,
    visibilityOptions,
    typeOptions,
    targetOptions,
    parentOptions,
    onChange,
}: MenuHierarchySectionProps) {
    const { t } = useTranslation();
    const isProtectedLockout =
        data.guard_name === 'admin' &&
        (PROTECTED_SLUGS.has(data.slug) ||
            data.link === 'admin.role-menu-permissions.index');

    return (
        <SectionCard
            title={t('templeMenus.hierarchySectionTitle')}
            description={t('templeMenus.hierarchySectionDescription')}
        >
            <AppStack gap="md">
                <AppGrid>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            required
                            searchable
                            label={t('templeMenus.guardName')}
                            placeholder={t('templeMenus.guardPlaceholder')}
                            data={guardOptions}
                            value={data.guard_name || null}
                            error={errors.guard_name}
                            onChange={(v) => onChange('guard_name', v ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            required
                            searchable
                            label={t('templeMenus.visibility')}
                            placeholder={t('templeMenus.visibilityPlaceholder')}
                            data={visibilityOptions}
                            value={data.visibility || null}
                            error={errors.visibility}
                            onChange={(v) => onChange('visibility', v ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            required
                            searchable
                            label={t('templeMenus.type')}
                            placeholder={t('templeMenus.typePlaceholder')}
                            data={typeOptions}
                            value={data.type || null}
                            error={errors.type}
                            onChange={(v) => onChange('type', v ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            required
                            searchable
                            label={t('templeMenus.target')}
                            placeholder={t('templeMenus.targetPlaceholder')}
                            data={targetOptions}
                            value={data.target || null}
                            error={errors.target}
                            onChange={(v) => onChange('target', v ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <SelectField
                            searchable
                            clearable
                            label={t('templeMenus.parentId')}
                            placeholder={t('templeMenus.parentPlaceholder')}
                            data={parentOptions}
                            value={data.parent_id || null}
                            error={errors.parent_id}
                            onChange={(v) => onChange('parent_id', v ?? '')}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={{ base: 12, md: 6 }}>
                        <NumberField
                            label={t('templeMenus.displayOrder')}
                            min={0}
                            value={data.display_order}
                            error={errors.display_order}
                            onChange={(v) => onChange('display_order', Number(v || 0))}
                        />
                    </AppGrid.Col>
                    <AppGrid.Col span={12}>
                        <SwitchField
                            label={t('templeMenus.isActive')}
                            description={t('templeMenus.isActiveHelpText')}
                            checked={isProtectedLockout ? true : data.is_active}
                            disabled={isProtectedLockout}
                            error={errors.is_active}
                            onChange={(e) => {
                                if (!isProtectedLockout) {
                                    onChange('is_active', e.currentTarget.checked);
                                }
                            }}
                        />
                    </AppGrid.Col>
                </AppGrid>

                {isProtectedLockout && (
                    <FeedbackAlert
                        color="yellow"
                        icon={<Icon name="shieldCheck" size={18} />}
                    >
                        {t('templeMenus.cannotDisableProtectedMenu')}
                    </FeedbackAlert>
                )}
            </AppStack>
        </SectionCard>
    );
}
