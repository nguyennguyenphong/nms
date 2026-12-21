import { useTranslation } from '@/shared/i18n';
import { AppGrid, IconSelectField, SectionCard, TextField } from '@/shared/ui';

import type { TempleMenuFormValues } from '@/features/admin/temple-menus/components/TempleMenuForm/types';

interface MenuInformationSectionProps {
    data: TempleMenuFormValues;
    errors: Partial<Record<keyof TempleMenuFormValues, string>>;
    onChange: <K extends keyof TempleMenuFormValues>(
        key: K,
        value: TempleMenuFormValues[K],
    ) => void;
}

export default function MenuInformationSection({
    data,
    errors,
    onChange,
}: MenuInformationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('templeMenus.informationSectionTitle')}
            description={t('templeMenus.informationSectionDescription')}
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        autoFocus
                        required
                        label={t('templeMenus.title')}
                        value={data.title}
                        error={errors.title}
                        onChange={(e) => onChange('title', e.currentTarget.value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        label={t('templeMenus.titleVi')}
                        value={data.title_vi}
                        error={errors.title_vi}
                        onChange={(e) => onChange('title_vi', e.currentTarget.value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        label={t('templeMenus.titleEn')}
                        value={data.title_en}
                        error={errors.title_en}
                        onChange={(e) => onChange('title_en', e.currentTarget.value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        label={t('templeMenus.titleZh')}
                        value={data.title_zh}
                        error={errors.title_zh}
                        onChange={(e) => onChange('title_zh', e.currentTarget.value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        label={t('templeMenus.slug')}
                        value={data.slug}
                        error={errors.slug}
                        onChange={(e) => onChange('slug', e.currentTarget.value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeMenus.link')}
                        value={data.link}
                        error={errors.link}
                        onChange={(e) => onChange('link', e.currentTarget.value)}
                    />
                </AppGrid.Col>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <IconSelectField
                        label={t('templeMenus.icon')}
                        placeholder={t('templeMenus.iconPlaceholder')}
                        value={data.icon}
                        error={errors.icon}
                        onChange={(value) => onChange('icon', value ?? '')}
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
