import { Grid } from '@mantine/core';

import type {
    PageFormChange,
    PageFormData,
} from '@/features/admin/pages/components/PageForm/types';
import type { PageItem } from '@/features/admin/pages/types';
import { useTranslation } from '@/shared/i18n';
import SwitchField from '@/shared/ui/forms/SwitchField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface PageConfigurationSectionProps {
    item?: PageItem | null;
    value: PageFormData;
    errors: Partial<Record<keyof PageFormData, string>>;
    onChange: PageFormChange;
}

export default function PageConfigurationSection({
    item,
    value,
    errors,
    onChange,
}: PageConfigurationSectionProps) {
    const { t } = useTranslation();
    const isSystemPage = Boolean(item?.is_system);

    return (
        <SectionCard
            title={t('cards.pagesConfiguration')}
            description={t('cards.pagesConfigurationDescription')}
        >
            <Grid>
                <Grid.Col span={{ base: 12, md: 6 }}>
                    <SwitchField
                        label={t('pages.isActive')}
                        checked={value.is_active}
                        error={errors.is_active}
                        onChange={(event) =>
                            onChange('is_active', event.currentTarget.checked)
                        }
                    />
                </Grid.Col>

                <Grid.Col span={{ base: 12, md: 6 }}>
                    <SwitchField
                        label={t('pages.isSystem')}
                        disabled={isSystemPage}
                        checked={value.is_system}
                        error={errors.is_system}
                        onChange={(event) =>
                            onChange('is_system', event.currentTarget.checked)
                        }
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
