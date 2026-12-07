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
            title={t('retreat.scheduleSection')}
            description={t('retreat.scheduleSectionDescription')}
        >
            <Stack gap="md">
                <Grid>
                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <DateField
                            mode="datetime"
                            required
                            label={t('retreat.startTime')}
                            placeholder="YYYY-MM-DD HH:mm:ss"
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
                            label={t('retreat.endTime')}
                            placeholder="YYYY-MM-DD HH:mm:ss"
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
                            label={t('retreat.feeAmount')}
                            placeholder={t('retreat.feeAmountPlaceholder')}
                            min={0}
                            value={value.fee_amount}
                            error={errors?.fee_amount}
                            onChange={(nextValue) => onChange('fee_amount', nextValue === '' ? 0 : nextValue)}
                        />
                    </Grid.Col>

                    <Grid.Col span={{ base: 12, md: 6 }}>
                        <NumberField
                            label={t('retreat.maxParticipants')}
                            placeholder={t('retreat.maxParticipantsPlaceholder')}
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
