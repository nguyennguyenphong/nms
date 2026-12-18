import { Grid } from '@mantine/core';

import type {
    PageFormChange,
    PageFormData,
} from '@/features/admin/pages/components/PageForm/types';
import { useTranslation } from '@/shared/i18n';
import TextareaField from '@/shared/ui/forms/TextareaField';
import TextField from '@/shared/ui/forms/TextField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface PageSeoSectionProps {
    value: PageFormData;
    errors: Partial<Record<keyof PageFormData, string>>;
    onChange: PageFormChange;
}

export default function PageSeoSection({
    value,
    errors,
    onChange,
}: PageSeoSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.pagesSeo')}
            description={t('cards.pagesSeoDescription')}
        >
            <Grid>
                <Grid.Col span={12}>
                    <TextField
                        label={t('input.labels.metaTitle')}
                        placeholder={t('input.placeholders.metaTitle')}
                        value={value.meta_title}
                        error={errors.meta_title}
                        onChange={(event) =>
                            onChange('meta_title', event.currentTarget.value)
                        }
                    />
                </Grid.Col>
                <Grid.Col span={12}>
                    <TextareaField
                        label={t('input.labels.metaDescription')}
                        placeholder={t('input.placeholders.metaDescription')}
                        value={value.meta_description}
                        error={errors.meta_description}
                        rows={3}
                        onChange={(event) =>
                            onChange(
                                'meta_description',
                                event.currentTarget.value,
                            )
                        }
                    />
                </Grid.Col>
            </Grid>
        </SectionCard>
    );
}
