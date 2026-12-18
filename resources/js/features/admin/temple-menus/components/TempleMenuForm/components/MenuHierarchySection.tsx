import { Grid } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import NumberField from '@/shared/ui/forms/NumberField';
import SelectField from '@/shared/ui/forms/SelectField';
import SwitchField from '@/shared/ui/forms/SwitchField';
import SectionCard from '@/shared/ui/layout/SectionCard';

import type { TempleMenuFormValues } from '@/features/admin/temple-menus/components/TempleMenuForm/types';
import type { SelectOption } from '@/features/admin/temple-menus/types';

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

    return (
        <SectionCard title={t('templeMenus.hierarchySectionTitle')}>
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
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
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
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
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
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
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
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
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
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
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <NumberField
                        label={t('templeMenus.displayOrder')}
                        min={0}
                        value={data.display_order}
                        error={errors.display_order}
                        onChange={(v) => onChange('display_order', Number(v || 0))}
                    />
                </Grid.Col>
                <Grid.Col span={12}>
                    <SwitchField
                        label={t('templeMenus.isActive')}
                        checked={data.is_active}
                        error={errors.is_active}
                        onChange={(e) => onChange('is_active', e.currentTarget.checked)}
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
