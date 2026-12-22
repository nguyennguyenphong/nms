import type { TempleAchievementFormValues } from '@/features/admin/temple-achievements/components/TempleAchievementForm/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    NumberField,
    SectionCard,
    SwitchField,
} from '@/shared/ui';

interface AchievementConfigurationSectionProps {
    data: TempleAchievementFormValues;
    errors: Partial<Record<keyof TempleAchievementFormValues, string>>;
    onChange: <K extends keyof TempleAchievementFormValues>(
        key: K,
        value: TempleAchievementFormValues[K],
    ) => void;
}

export default function AchievementConfigurationSection({
    data,
    errors,
    onChange,
}: AchievementConfigurationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('templeAchievements.configurationSectionTitle')}
            description={t('templeAchievements.configurationSectionDescription')}
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <NumberField
                        label={t('templeAchievements.displayOrder')}
                        description={t('templeAchievements.displayOrderHelpText')}
                        min={0}
                        max={9999}
                        value={data.display_order}
                        error={errors.display_order}
                        onChange={(value) =>
                            onChange('display_order', Number(value || 0))
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SwitchField
                        label={t('templeAchievements.isActive')}
                        description={t('templeAchievements.isActiveHelpText')}
                        checked={data.is_active}
                        error={errors.is_active}
                        onChange={(event) =>
                            onChange('is_active', event.currentTarget.checked)
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
