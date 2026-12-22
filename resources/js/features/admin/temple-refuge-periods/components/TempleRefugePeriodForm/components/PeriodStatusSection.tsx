import type { TempleRefugePeriodFormValues } from '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, SectionCard, SwitchField } from '@/shared/ui';

interface PeriodStatusSectionProps {
    data: TempleRefugePeriodFormValues;
    errors: Partial<Record<keyof TempleRefugePeriodFormValues, string>>;
    onChange: <K extends keyof TempleRefugePeriodFormValues>(
        key: K,
        value: TempleRefugePeriodFormValues[K],
    ) => void;
}

export default function PeriodStatusSection({
    data,
    errors,
    onChange,
}: PeriodStatusSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('templeRefugePeriods.statusSectionTitle')}
            description={t('templeRefugePeriods.statusSectionDescription')}
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SwitchField
                        label={t('templeRefugePeriods.isOpen')}
                        description={t('templeRefugePeriods.isOpenHelpText')}
                        checked={data.is_open}
                        error={errors.is_open}
                        onChange={(event) =>
                            onChange('is_open', event.currentTarget.checked)
                        }
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 6 }}>
                    <SwitchField
                        label={t('templeRefugePeriods.isActive')}
                        description={t('templeRefugePeriods.isActiveHelpText')}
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
