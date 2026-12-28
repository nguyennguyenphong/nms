import { Stack } from '@mantine/core';

import type { TempleHeroFormValues } from '@/features/admin/temple-heroes/components/TempleHeroForm/types';
import type { SelectOption } from '@/features/admin/temple-heroes/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppGrid,
    SectionCard,
    SelectField,
    TextareaField,
    TextField,
} from '@/shared/ui';

interface HeroBasicSectionProps {
    data: TempleHeroFormValues;
    errors: Partial<Record<keyof TempleHeroFormValues, string>>;
    menuOptions: SelectOption[];
    heroModeOptions: SelectOption[];
    onChange: <K extends keyof TempleHeroFormValues>(
        key: K,
        value: TempleHeroFormValues[K],
    ) => void;
}

export default function HeroBasicSection({
    data,
    errors,
    menuOptions,
    heroModeOptions,
    onChange,
}: HeroBasicSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.templeHeroGeneralTitle')}
            description={t('cards.templeHeroGeneralDescription')}
        >
            <Stack gap="md">
                <AppGrid>
                <AppGrid.Col span={12}>
                    <TextField
                        required
                        autoFocus
                        label={t('templeHeroes.title')}
                        placeholder={t('templeHeroes.titlePlaceholder')}
                        value={data.title}
                        error={errors.title}
                        onChange={(e) => onChange('title', e.currentTarget.value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={12}>
                    <TextField
                        required
                        label={t('templeHeroes.slug')}
                        placeholder={t('templeHeroes.slugPlaceholder')}
                        description={t('input.helptexts.slug')}
                        value={data.slug}
                        error={errors.slug}
                        onChange={(e) => onChange('slug', e.currentTarget.value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        required
                        label={t('templeHeroes.heroModeSelect')}
                        placeholder={t('templeHeroes.heroModePlaceholder')}
                        data={heroModeOptions}
                        value={data.hero_mode}
                        error={errors.hero_mode}
                        onChange={(value) =>
                            onChange('hero_mode', value ?? 'image_text')
                        }
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SelectField
                        searchable
                        clearable
                        label={t('templeHeroes.menuSelectLabel')}
                        placeholder={t('templeHeroes.menuPlaceholder')}
                        data={menuOptions}
                        value={data.menu_id || null}
                        error={errors.menu_id}
                        onChange={(value) => onChange('menu_id', value ?? '')}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={12}>
                    <TextareaField
                        autosize
                        label={t('templeHeroes.description')}
                        placeholder={t('templeHeroes.descriptionPlaceholder')}
                        value={data.description}
                        error={errors.description}
                        onChange={(e) =>
                            onChange('description', e.currentTarget.value)
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
            </Stack>
        </SectionCard>
    );
}
