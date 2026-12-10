import { Grid } from '@mantine/core';

import type { ScriptureFormData } from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import SwitchField from '@/shared/ui/forms/SwitchField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface ScriptureConfigurationSectionProps {
    data: ScriptureFormData;
    onChange: <K extends keyof ScriptureFormData>(field: K, value: ScriptureFormData[K]) => void;
}

export default function ScriptureConfigurationSection({
    data,
    onChange,
}: ScriptureConfigurationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('templeScripture.formSettingsTitle')}
            description={t('templeScripture.formSettingsDescription')}
            padding="md"
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 4 }}>
                    <SwitchField
                        label={t('templeScripture.isPublic')}
                        description={t('templeScripture.isPublicHint')}
                        checked={data.is_public}
                        onChange={(event) => onChange('is_public', event.currentTarget.checked)}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 4 }}>
                    <SwitchField
                        label={t('templeScripture.isFeatured')}
                        description={t('templeScripture.isFeaturedHint')}
                        checked={data.is_featured}
                        onChange={(event) => onChange('is_featured', event.currentTarget.checked)}
                    />
                </Grid.Col>
                <Grid.Col span={{ base: 12, md: 4 }}>
                    <SwitchField
                        label={t('templeScripture.isDownloaded')}
                        description={t('templeScripture.isDownloadedHint')}
                        checked={data.is_downloaded}
                        onChange={(event) => onChange('is_downloaded', event.currentTarget.checked)}
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
