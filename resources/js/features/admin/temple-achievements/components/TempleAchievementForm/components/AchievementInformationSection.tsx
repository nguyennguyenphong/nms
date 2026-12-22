import type { TempleAchievementFormValues } from '@/features/admin/temple-achievements/components/TempleAchievementForm/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    ColorField,
    IconSelectField,
    ImageUploadField,
    SectionCard,
    TextField,
} from '@/shared/ui';

interface AchievementInformationSectionProps {
    data: TempleAchievementFormValues;
    errors: Partial<Record<keyof TempleAchievementFormValues, string>>;
    onChange: <K extends keyof TempleAchievementFormValues>(
        key: K,
        value: TempleAchievementFormValues[K],
    ) => void;
}

export default function AchievementInformationSection({
    data,
    errors,
    onChange,
}: AchievementInformationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('templeAchievements.informationSectionTitle')}
            description={t('templeAchievements.informationSectionDescription')}
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        autoFocus
                        label={t('templeAchievements.name')}
                        placeholder={t('templeAchievements.namePlaceholder')}
                        description={t('templeAchievements.nameHelpText')}
                        value={data.achievement_name}
                        error={errors.achievement_name}
                        maxLength={255}
                        onChange={(event) =>
                            onChange(
                                'achievement_name',
                                event.currentTarget.value,
                            )
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeAchievements.slug')}
                        placeholder={t('templeAchievements.slugPlaceholder')}
                        description={t('templeAchievements.slugHelpText')}
                        value={data.slug}
                        error={errors.slug}
                        maxLength={255}
                        onChange={(event) =>
                            onChange('slug', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <IconSelectField
                        label={t('templeAchievements.icon')}
                        placeholder={t('templeAchievements.iconPlaceholder')}
                        description={t('templeAchievements.iconHelpText')}
                        value={data.achievement_icon}
                        error={errors.achievement_icon}
                        onChange={(value) =>
                            onChange('achievement_icon', value ?? '')
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <ColorField
                        label={t('templeAchievements.iconColor')}
                        placeholder={t('templeAchievements.iconColorPlaceholder')}
                        description={t('templeAchievements.iconColorHelpText')}
                        value={data.achievement_icon_color}
                        error={errors.achievement_icon_color}
                        onChange={(value) =>
                            onChange('achievement_icon_color', value)
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={12}>
                    <ImageUploadField
                        label={t('templeAchievements.image')}
                        description={t('templeAchievements.imageHelpText')}
                        value={data.achievement_image}
                        error={errors.achievement_image}
                        onChange={(file) => {
                            onChange('achievement_image', file);
                            if (file) {
                                onChange('remove_image', false);
                            }
                        }}
                        onRemoveExisting={() => onChange('remove_image', true)}
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
