import { Grid } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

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
        <SectionCard title={t('templeMenus.informationSectionTitle')}>
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        label={t('templeMenus.title')}
                        value={data.title}
                        error={errors.title}
                        onChange={(e) => onChange('title', e.currentTarget.value)}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeMenus.titleVi')}
                        value={data.title_vi}
                        error={errors.title_vi}
                        onChange={(e) => onChange('title_vi', e.currentTarget.value)}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeMenus.titleEn')}
                        value={data.title_en}
                        error={errors.title_en}
                        onChange={(e) => onChange('title_en', e.currentTarget.value)}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeMenus.titleZh')}
                        value={data.title_zh}
                        error={errors.title_zh}
                        onChange={(e) => onChange('title_zh', e.currentTarget.value)}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        label={t('templeMenus.slug')}
                        value={data.slug}
                        error={errors.slug}
                        onChange={(e) => onChange('slug', e.currentTarget.value)}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeMenus.link')}
                        value={data.link}
                        error={errors.link}
                        onChange={(e) => onChange('link', e.currentTarget.value)}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeMenus.icon')}
                        value={data.icon}
                        error={errors.icon}
                        onChange={(e) => onChange('icon', e.currentTarget.value)}
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
