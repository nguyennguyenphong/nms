import type { TempleRefugePeriodFormValues } from '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, SectionCard, TextareaField, TextField } from '@/shared/ui';

interface PeriodInformationSectionProps {
    data: TempleRefugePeriodFormValues;
    errors: Partial<Record<keyof TempleRefugePeriodFormValues, string>>;
    onChange: <K extends keyof TempleRefugePeriodFormValues>(
        key: K,
        value: TempleRefugePeriodFormValues[K],
    ) => void;
}

export default function PeriodInformationSection({
    data,
    errors,
    onChange,
}: PeriodInformationSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('templeRefugePeriods.informationSectionTitle')}
            description={t('templeRefugePeriods.informationSectionDescription')}
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        required
                        autoFocus
                        label={t('templeRefugePeriods.title')}
                        placeholder={t('templeRefugePeriods.titlePlaceholder')}
                        description={t('templeRefugePeriods.titleHelpText')}
                        value={data.title}
                        error={errors.title}
                        maxLength={255}
                        onChange={(event) =>
                            onChange('title', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeRefugePeriods.slug')}
                        placeholder={t('templeRefugePeriods.slugPlaceholder')}
                        description={t('templeRefugePeriods.slugHelpText')}
                        value={data.slug}
                        error={errors.slug}
                        maxLength={255}
                        onChange={(event) =>
                            onChange('slug', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeRefugePeriods.refugeMaster')}
                        placeholder={t('templeRefugePeriods.refugeMasterPlaceholder')}
                        value={data.refuge_master}
                        error={errors.refuge_master}
                        maxLength={255}
                        onChange={(event) =>
                            onChange('refuge_master', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <TextField
                        label={t('templeRefugePeriods.location')}
                        placeholder={t('templeRefugePeriods.locationPlaceholder')}
                        value={data.location}
                        error={errors.location}
                        maxLength={255}
                        onChange={(event) =>
                            onChange('location', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={12}>
                    <TextareaField
                        label={t('templeRefugePeriods.description')}
                        placeholder={t('templeRefugePeriods.descriptionPlaceholder')}
                        value={data.description}
                        error={errors.description}
                        rows={3}
                        maxLength={2000}
                        onChange={(event) =>
                            onChange('description', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
