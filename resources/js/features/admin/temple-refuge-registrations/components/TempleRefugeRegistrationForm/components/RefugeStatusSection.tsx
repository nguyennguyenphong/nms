import type { TempleRefugeRegistrationFormValues } from '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/types';
import type { SelectOption } from '@/features/admin/temple-refuge-registrations/types';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, SectionCard, SelectField, TextareaField } from '@/shared/ui';

interface RefugeStatusSectionProps {
    data: TempleRefugeRegistrationFormValues;
    errors: Partial<Record<keyof TempleRefugeRegistrationFormValues, string>>;
    statusOptions: SelectOption[];
    onChange: <K extends keyof TempleRefugeRegistrationFormValues>(
        key: K,
        value: TempleRefugeRegistrationFormValues[K],
    ) => void;
}

export default function RefugeStatusSection({
    data,
    errors,
    statusOptions,
    onChange,
}: RefugeStatusSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('templeRefugeRegistrations.statusSectionTitle')}
            description={t('templeRefugeRegistrations.statusSectionDescription')}
        >
            <AppGrid>
                <AppGrid.Col span={{ base: 12, md: 4 }}>
                    <SelectField
                        required
                        label={t('templeRefugeRegistrations.status')}
                        placeholder={t('templeRefugeRegistrations.statusPlaceholder')}
                        data={statusOptions}
                        value={data.status || null}
                        error={errors.status}
                        onChange={(value) => onChange('status', value ?? 'pending')}
                    />
                </AppGrid.Col>

                <AppGrid.Col span={{ base: 12, md: 8 }}>
                    <TextareaField
                        label={t('templeRefugeRegistrations.note')}
                        placeholder={t('templeRefugeRegistrations.notePlaceholder')}
                        value={data.note}
                        error={errors.note}
                        rows={2}
                        maxLength={2000}
                        onChange={(event) =>
                            onChange('note', event.currentTarget.value)
                        }
                    />
                </AppGrid.Col>
            </AppGrid>
        </SectionCard>
    );
}
