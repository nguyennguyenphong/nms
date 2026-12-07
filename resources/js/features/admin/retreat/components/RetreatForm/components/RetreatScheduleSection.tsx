import { Grid, Stack } from '@mantine/core';

import type {
    RetreatFormChange,
    RetreatFormData,
} from '@/features/admin/retreat/types';
import { useTranslation } from '@/shared/i18n';
import DateField from '@/shared/ui/forms/DateField';
import NumberField from '@/shared/ui/forms/NumberField';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface RetreatScheduleSectionProps {
    value: RetreatFormData;
    errors?: Partial<Record<keyof RetreatFormData, string>>;
    onChange: RetreatFormChange;
}

export default function RetreatScheduleSection({
    value,
    errors,
    onChange,
}: RetreatScheduleSectionProps) {
    const { t } = useTranslation();

    return (
        <SectionCard
            title={t('cards.retreatSchedule')}
            description={t('cards.retreatScheduleDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <DateField
                            mode="datetime"
                            required
                            label={t('input.labels.startDate')}
                            placeholder={t('input.placeholders.startDate')}
                            value={value.start_time || null}
                            error={errors?.start_time}
                            onChange={(nextValue) => onChange('start_time', nextValue ?? '')}
                            dateTimePickerProps={{
                                valueFormat: 'YYYY-MM-DD HH:mm:ss',
                                timePickerProps: {
                                    format: '24h',
                                    withSeconds: true,
                                },
                                clearable: true,
                            }}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <DateField
                            mode="datetime"
                            required
                            label={t('input.labels.endDate')}
                            placeholder={t('input.placeholders.endDate')}
                            value={value.end_time || null}
                            error={errors?.end_time}
                            onChange={(nextValue) => onChange('end_time', nextValue ?? '')}
                            dateTimePickerProps={{
                                valueFormat: 'YYYY-MM-DD HH:mm:ss',
                                timePickerProps: {
                                    format: '24h',
                                    withSeconds: true,
                                },
                                clearable: true,
                            }}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <NumberField
                            required
                            label={t('input.labels.feeAmount')}
                            placeholder={t('input.placeholders.feeAmount')}
                            min={0}
                            value={value.fee_amount}
                            error={errors?.fee_amount}
                            onChange={(nextValue) => onChange('fee_amount', nextValue === '' ? 0 : nextValue)}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <NumberField
                            label={t('input.labels.maxParticipants')}
                            placeholder={t('input.placeholders.maxParticipants')}
                            min={0}
                            value={value.max_participants ?? ''}
                            error={errors?.max_participants}
                            onChange={(nextValue) =>
                                onChange('max_participants', nextValue === '' ? null : Number(nextValue))
                            }
                        />
                    </Grid.Col>
                </Grid>
            </Stack>
        </SectionCard>
    );
}
